<?php

declare(strict_types=1);

namespace Endermanbugzjfc\NoBedrockBridging;

use AxolotlBucketLabs\Customies\Customies;
use AxolotlBucketLabs\ResourcePackManager\ResourcePackManager;
use cosmicpe\npcdialogue\NpcDialogueManager;
use pocketmine\event\block\BlockPlaceEvent;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\plugin\DisablePluginException;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;
use function str_starts_with;
use function yaml_parse;

final class Main extends PluginBase implements Listener {
    protected function onEnable() : void {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new DisablePluginException("NoBedrockBridging requires the Customies plugin.");
        }

        if (!ResourcePackManager::compileAndRegister($this)) {
            throw new DisablePluginException();
        }

        if (!NpcDialogueManager::isRegistered()) {
            NpcDialogueManager::register($this);
        }

        DialogueEntity::register($customies->getEntities());
        $this->getServer()->getPluginManager()->registerEvents($this, $this);

        foreach ($this->getResources() as $path => $file) {
            if (!str_starts_with($path, "translations/")) {
                continue;
            }
            $fileObject = $file->openFile();
            $raw = $fileObject->fread($file->getSize());
            unset($fileObject);
            if ($raw === false) {
                $this->getLogger()->warning("Could not read translation resource: $path");
                continue;
            }

            $data = yaml_parse($raw);
            if (!is_array($data) || !isset($data["dialogue"], $data["codes"]) || !is_array($data["dialogue"]) || !is_array($data["codes"])) {
                $this->getLogger()->warning("Skipping invalid translation resource: $path");
                continue;
            }

            $entries = $data["dialogue"];
            if (!isset($entries["title"], $entries["body"]) || !is_string($entries["title"]) || !is_string($entries["body"])) {
                $this->getLogger()->warning("Skipping translation without dialogue text: $path");
                continue;
            }

            foreach ($data["codes"] as $code) {
                if (!is_string($code)) {
                    continue;
                }
                $this->messages[$code] = new DialogueMessages(
                    title: TextFormat::colorize($entries["title"]),
                    body: TextFormat::colorize($entries["body"]),
                );
            }
        }
    }

    protected function onDisable() : void {
        ResourcePackManager::unregister($this);
    }

    /**
     * @phpstan-var array<string, DialogueMessages> Key = language code. (Example: en_GB)
     */
    private array $messages = [];

    public function onBlockPlace(BlockPlaceEvent $event) : void {
        $player = $event->getPlayer();
        if ($player->getAllowFlight()) {
            return;
        }
        if ($player->hasPermission("nobedrockbridging.bypass")) {
            return;
        }

        $against = $event->getBlockAgainst()->getPosition();
        $down = $player->getPosition()->floor()->down();
        if (!$against->equals($down)) {
            return;
        }
        $forwardDown = $down->getSide($player->getHorizontalFacing());
        foreach ($event->getTransaction()->getBlocks() as [$x, $y, $z, $block]) {
            $newPos = new Vector3($x, $y, $z);
            if (!$newPos->equals($forwardDown)) {
                continue;
            }

            $event->cancel();
            $this->movementLocks[$player->getId()] = true;
            $teleportPos = $against->up()->add(.5, 0, .5);
            $player->teleport($teleportPos);
            DialogueEntity::spawnAndOpenDialogue(
                plugin: $this,
                player: $player,
                onClose: function (Player $player) use ($teleportPos) : void {
                    unset($this->movementLocks[$player->getId()]);
                    $player->teleport($teleportPos);
                },
                msg: $this->messages[$player->getLocale()] ?? $this->messages["en_GB"],
            );
        }
    }

    /**
     * @phpstan-var array<int, true> Key = player entity runtime ID.
     */
    private array $movementLocks = [];

    public function onPlayerMove(PlayerMoveEvent $event) : void {
        $player = $event->getPlayer();
        if (!isset($this->movementLocks[$player->getId()])) {
            return;
        }

        $event->cancel();
    }

    public function onEntityDamage(EntityDamageEvent $event) : void {
        unset($this->movementLocks[$event->getEntity()->getId()]);
    }
}

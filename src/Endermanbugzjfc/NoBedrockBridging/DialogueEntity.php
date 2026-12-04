<?php

declare(strict_types=1);

namespace Endermanbugzjfc\NoBedrockBridging;

use AxolotlBucketLabs\Customies\Entity\EntityDefinition;
use AxolotlBucketLabs\Customies\Registry\EntityRegistry;
use Closure;
use cosmicpe\npcdialogue\NpcDialogueBuilder;
use cosmicpe\npcdialogue\NpcDialogueManager;
use pocketmine\entity\EntitySizeInfo;
use pocketmine\entity\Living;
use pocketmine\event\entity\EntityDamageEvent;
use pocketmine\player\Player;
use pocketmine\plugin\Plugin;

final class DialogueEntity extends Living {
    public static function register(EntityRegistry $entities) : void {
        $entities->register(new EntityDefinition(
            identifier: self::getNetworkTypeId(),
            className: self::class,
        ));
    }

    /**
     * @param Closure(Player): void $onClose
     */
    public static function spawnAndOpenDialogue(Plugin $plugin, Player $player, Closure $onClose, DialogueMessages $msg) : void {
        NpcDialogueManager::send($player, NpcDialogueBuilder::create()
            ->setName($msg->title)
            ->setText($msg->body)
            ->setEntityNpcTexture(self::getNetworkTypeId())
            ->setCloseListener($onClose)
            ->build());
    }

    public static function getNetworkTypeId() : string {
        return "no_bedrock_bridging:dialogue_entity";
    }

    public function getName() : string {
        return "Dialogue Entity";
    }

    protected bool $gravityEnabled = false;
    public function attack(EntityDamageEvent $source) : void {
        if ($source->isCancelled()) return;
        $this->flagForDespawn();
    }

    protected function getInitialSizeInfo() : EntitySizeInfo {
        // Randomly filled values:
        return new EntitySizeInfo(height: 1, width: 1, eyeHeight: null);
    }
}

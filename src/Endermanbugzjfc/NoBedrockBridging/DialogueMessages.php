<?php

declare(strict_types=1);

namespace Endermanbugzjfc\NoBedrockBridging;

final class DialogueMessages {
    public function __construct(
        public readonly string $title,
        public readonly string $body,
    ) {
    }
}

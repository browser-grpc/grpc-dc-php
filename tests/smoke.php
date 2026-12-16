<?php
require __DIR__ . "/../vendor/autoload.php";

use Grpcdc\Codec;
use Grpcdc\Wire;

if (!class_exists(\Grpcdc\Eventbus::class) || !class_exists(\Grpcdc\EventbusGit::class)) {
    throw new RuntimeException("EventBus runtime did not load");
}
$frame = [Wire::FRAME_DATA, 17, "x\0y"];
if (Codec::decodeFrame(Codec::encodeFrame(...$frame)) !== $frame) {
    throw new RuntimeException("Binary frame mismatch");
}

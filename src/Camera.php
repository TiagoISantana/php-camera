<?php

/**
 * Camera PHP Extension Stubs
 * Auto-generated based on the C implementation
 */

/**
 * Class Camera
 */
class Camera
{
    /**
     * List available video capture devices.
     *
     * @return string[] Array of device paths (e.g. /dev/video0)
     */
    public function getDevices(): array {}

    /**
     * Capture a snapshot from a camera device.
     *
     * @param string $device Path to the device (e.g. /dev/video0)
     * @param int $width Image width
     * @param int $height Image height
     * @return string JPEG binary data
     */
    public function snapshot(string $device, int $width = 640, int $height = 480): string {}

    /**
     * Detect motion by comparing two consecutive frames.
     *
     * @param string $device Path to device
     * @param float $threshold Percentage difference threshold (0-100)
     * @param int $width Frame width
     * @param int $height Frame height
     * @return bool True if motion detected
     */
    public function detectMotion(string $device, float $threshold, int $width = 320, int $height = 240): bool {}
}
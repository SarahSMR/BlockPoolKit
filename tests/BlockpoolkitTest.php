<?php
/**
 * Tests for BlockPoolKit
 */

use PHPUnit\Framework\TestCase;
use Blockpoolkit\Blockpoolkit;

class BlockpoolkitTest extends TestCase {
    private Blockpoolkit $instance;

    protected function setUp(): void {
        $this->instance = new Blockpoolkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blockpoolkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

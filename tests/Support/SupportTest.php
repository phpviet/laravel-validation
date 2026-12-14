<?php

declare(strict_types=1);

namespace PHPViet\Laravel\Validation\Tests\Support;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PHPViet\Laravel\Validation\Support\IdNumber;
use PHPViet\Laravel\Validation\Support\IpAddress;
use PHPViet\Laravel\Validation\Support\PhoneNumber;

class SupportTest extends TestCase
{
    #[DataProvider('mobiles')]
    public function testMobile(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, PhoneNumber::isMobile($value));
    }

    public static function mobiles(): array
    {
        return [
            ['0909113911', true],
            ['+84909113911', true],
            ['84909113911', true],
            ['0209113911', false],
            ["0909113911\n", false],
            ['0909113911!@#', false],
            [null, false],
            [[], false],
        ];
    }

    #[DataProvider('landLines')]
    public function testLandLine(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, PhoneNumber::isLandLine($value));
    }

    public static function landLines(): array
    {
        return [
            ['02838223456', true],
            ['+842438223456', true],
            ['0909113911', false],
            ['0283822345', false],
        ];
    }

    #[DataProvider('ids')]
    public function testIdNumber(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, IdNumber::isValid($value));
    }

    public static function ids(): array
    {
        return [
            ['025123456', true],
            ['079123456789', true],
            ['12345', false],
            ['abcdefghi', false],
            [null, false],
        ];
    }

    public function testIpVersions(): void
    {
        $this->assertTrue(IpAddress::isVietnam('113.173.134.203'));
        $this->assertTrue(IpAddress::isVietnam('113.173.134.203', IpAddress::IPV4));
        $this->assertFalse(IpAddress::isVietnam('113.173.134.203', IpAddress::IPV6));
        $this->assertTrue(IpAddress::isVietnam('2405:4800:102:1::3', IpAddress::IPV6));
        $this->assertFalse(IpAddress::isVietnam('8.8.8.8'));
        $this->assertFalse(IpAddress::isVietnam('not-an-ip'));
        $this->assertFalse(IpAddress::isVietnam(null));
    }

    public function testIpUnsupportedVersionThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        IpAddress::isVietnam('113.173.134.203', 99);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Imei;
use PHPUnit\Framework\TestCase;

final class ImeiTest extends TestCase
{
    public function test_accepts_a_checksum_correct_15_digit_imei(): void
    {
        $this->assertTrue(Imei::isValid('490154203237518'));
    }

    public function test_rejects_a_number_shorter_than_15_digits(): void
    {
        $this->assertFalse(Imei::isValid('49015420323751'));
    }

    public function test_rejects_a_number_longer_than_15_digits(): void
    {
        $this->assertFalse(Imei::isValid('4901542032375181'));
    }

    public function test_rejects_non_numeric_characters(): void
    {
        $this->assertFalse(Imei::isValid('49015420323751A'));
    }

    public function test_rejects_a_wrong_check_digit(): void
    {
        $this->assertFalse(Imei::isValid('490154203237519'));
    }

    public function test_normalises_spaces_and_dashes_before_validating(): void
    {
        $this->assertSame('490154203237518', Imei::normalize(' 490154-203237 518 '));
        $this->assertTrue(Imei::isValid('490154-203237-518'));
    }

    public function test_luhn_implementation_matches_a_known_device(): void
    {
        $this->assertTrue(Imei::passesLuhn('490154203237518'));
        $this->assertFalse(Imei::passesLuhn('490154203237519'));
    }
}

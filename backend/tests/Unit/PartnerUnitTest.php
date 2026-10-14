<?php

namespace Tests\Unit;

use App\Models\Partner;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class PartnerUnitTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    #[Test]
    public function it_identifies_hungarian_partner_as_not_foreign(): void
    {
        $countries = [
            'Magyarország',
            'magyarország',
            'Magyarorszag',
            'Hungary',
            'hungary',
        ];

        foreach ($countries as $country) {
            $partner = new Partner([
                'country' => $country,
            ]);

            $this->assertFalse(
                $partner->isForeign(),
                "{$country} should be domestic"
            );
        }
    }

    #[Test]
    public function it_identifies_foreign_partner_as_foreign(): void
    {
        $countries = [
            'Austria',
            'Germany',
            'Romania',
            'Slovakia',
        ];

        foreach ($countries as $country) {
            $partner = new Partner([
                'country' => $country,
            ]);

            $this->assertTrue(
                $partner->isForeign(),
                "{$country} should be foreign"
            );
        }
    }

    #[Test]
    public function it_defaults_to_domestic_if_country_is_empty(): void
    {
        $emptyValues = [
            null,
            '',
        ];

        foreach ($emptyValues as $country) {
            $partner = new Partner([
                'country' => $country,
            ]);

            $this->assertFalse($partner->isForeign());
        }
    }

    #[Test]
    public function it_identifies_partner_types_correctly(): void
    {
        $supplier = new Partner(['type' => 'supplier']);
        $this->assertTrue($supplier->isSupplier());
        $this->assertFalse($supplier->isCustomer());

        $customer = new Partner(['type' => 'customer']);
        $this->assertTrue($customer->isCustomer());
        $this->assertFalse($customer->isSupplier());
    }

    #[Test]
    public function it_validates_inactive_status_requires_notes(): void
    {
        $validPartners = [
            new Partner(['is_active' => true, 'notes' => null]),
            new Partner(['is_active' => true, 'notes' => 'Notes']),
            new Partner(['is_active' => false, 'notes' => 'Suspended']),
        ];

        foreach ($validPartners as $partner) {
            $this->assertTrue(
                $partner->hasValidStatus(),
                'Partner with is_active='.($partner->is_active ? 'true' : 'false')." and notes='{$partner->notes}' should be valid."
            );
        }

        $invalidPartners = [
            new Partner(['is_active' => false, 'notes' => null]),
            new Partner(['is_active' => false, 'notes' => '']),
        ];

        foreach ($invalidPartners as $partner) {
            $this->assertFalse(
                $partner->hasValidStatus(),
                'Inactive partner without notes should be invalid.'
            );
        }
    }
}

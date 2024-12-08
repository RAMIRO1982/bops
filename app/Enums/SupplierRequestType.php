<?php

namespace App\Enums;

enum SupplierRequestType: string
{
    case None = 'none';
    case UrgentPurchase = 'urgent_purchase';
    case RegularPurchase = 'regular_purchase';
    case SupplierProspecting = 'supplier_prospecting';
    case MarketQuotation = 'market_quotation';
    case BiddingProcess = 'bidding_process';

    public function label(): string
    {
        return match ($this) {
            self::None => '- Please choose an option -',
            self::UrgentPurchase => 'Urgent purchase',
            self::RegularPurchase => 'Regular purchase',
            self::SupplierProspecting => 'Supplier prospecting',
            self::MarketQuotation => 'Price quote (RFQ)',
            self::BiddingProcess => 'Bidding process (RFP)',
        };
    }

    public static function getLabelByValue(string $value): string
    {
        foreach (self::cases() as $case) {
            if ($case->value === $value) {
                return $case->label();
            }
        }

        return '';
    }
}

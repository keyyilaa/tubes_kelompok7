<?php

namespace Tests\Unit;

use App\Services\Payment\MidtransGateway;
use PHPUnit\Framework\TestCase;

class MidtransSignatureTest extends TestCase
{
    public function test_signature_and_status_mapping(): void
    {
        $g = new MidtransGateway('SB-Mid-server-test', false);
        $n = ['order_id' => 'T-0001-1', 'status_code' => '200', 'gross_amount' => '6000.00'];
        $n['signature_key'] = hash('sha512', 'T-0001-12006000.00SB-Mid-server-test');

        $this->assertTrue($g->validSignature($n));
        $this->assertFalse($g->validSignature(['signature_key' => 'palsu'] + $n));
        $this->assertSame('paid', MidtransGateway::mapStatus('settlement'));
        $this->assertSame('expired', MidtransGateway::mapStatus('expire'));
        $this->assertSame('pending', MidtransGateway::mapStatus('pending'));
    }
}

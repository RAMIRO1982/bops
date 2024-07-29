<?php

test('a payment can be deleted', function () {
    // Given we have a payment related to a company
    $payment = \App\Models\Payment::factory()->create();
    $company = \App\Models\Company::factory()->create();
    $company->sellerPaymentTerms()->save($payment);
    $company->buyerPaymentTerms()->save($payment);

    // When we delete the payment
    $payment->delete();

    // Then the payment and the relationship with the company should be removed
    $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
    $this->assertDatabaseMissing('company_buyer_payment', ['payment_id' => $payment->id]);
    $this->assertDatabaseMissing('company_seller_payment', ['payment_id' => $payment->id]);
});

<?php

namespace Unzer\Core\Tests\BusinessLogic\Domain\Integration\PaymentPage;

use PHPUnit\Framework\TestCase;
use Unzer\Core\BusinessLogic\Domain\Checkout\Models\Amount;
use Unzer\Core\BusinessLogic\Domain\Checkout\Models\Currency;
use Unzer\Core\BusinessLogic\Domain\Checkout\Models\DataBag;
use Unzer\Core\BusinessLogic\Domain\Integration\PaymentPage\NullPaymentResourceListener;
use Unzer\Core\BusinessLogic\Domain\Payments\PaymentPage\Models\PaymentPageCreateContext;
use UnzerSDK\Exceptions\UnzerApiException;

/**
 * Class NullPaymentResourceListenerTest.
 *
 * @package Unzer\Core\Tests\BusinessLogic\Domain\Integration\PaymentPage
 */
class NullPaymentResourceListenerTest extends TestCase
{
    /**
     * @return void
     */
    public function testBasketCreationFailureIsIgnored(): void
    {
        // Arrange
        $listener = new NullPaymentResourceListener();
        $context = new PaymentPageCreateContext(
            'card',
            'orderId',
            Amount::fromFloat(1.1, Currency::getDefault()),
            'https://shop.test/return',
            new DataBag([])
        );

        // Act
        $listener->onBasketCreationFailed($context, new UnzerApiException('Basket creation failed'));

        // Assert
        $this->expectNotToPerformAssertions();
    }
}

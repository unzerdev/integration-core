<?php

namespace Unzer\Core\Tests\BusinessLogic;

use ReflectionProperty;
use Unzer\Core\BusinessLogic\BootstrapComponent;
use Unzer\Core\BusinessLogic\Domain\Integration\PaymentPage\NullPaymentResourceListener;
use Unzer\Core\BusinessLogic\Domain\Integration\PaymentPage\PaymentResourceListener;
use Unzer\Core\BusinessLogic\Domain\Payments\InlinePayment\Services\InlinePaymentService;
use Unzer\Core\BusinessLogic\Domain\Payments\PaymentPage\Services\PaymentPageService;
use Unzer\Core\Infrastructure\ServiceRegister;
use Unzer\Core\Tests\BusinessLogic\Common\BaseTestCase;
use Unzer\Core\Tests\BusinessLogic\Common\Mocks\PaymentResourceListenerMock;
use Unzer\Core\Tests\Infrastructure\Common\TestServiceRegister;

/**
 * Class BootstrapComponentTest.
 *
 * @package Unzer\Core\Tests\BusinessLogic
 */
class BootstrapComponentTest extends BaseTestCase
{
    /**
     * @return void
     */
    public function testPaymentServicesGetTheNullListenerWhenNoneIsRegistered(): void
    {
        // Arrange
        TestBootstrapComponent::bootServices();

        // Act
        $paymentPageListener = $this->listenerOf(ServiceRegister::getService(PaymentPageService::class));
        $inlinePaymentListener = $this->listenerOf(ServiceRegister::getService(InlinePaymentService::class));

        // Assert
        self::assertInstanceOf(NullPaymentResourceListener::class, $paymentPageListener);
        self::assertInstanceOf(NullPaymentResourceListener::class, $inlinePaymentListener);
    }

    /**
     * @return void
     */
    public function testPaymentServicesGetTheRegisteredListener(): void
    {
        // Arrange
        $listener = new PaymentResourceListenerMock();
        TestServiceRegister::registerService(PaymentResourceListener::class, static function () use ($listener) {
            return $listener;
        });
        TestBootstrapComponent::bootServices();

        // Act
        $paymentPageListener = $this->listenerOf(ServiceRegister::getService(PaymentPageService::class));
        $inlinePaymentListener = $this->listenerOf(ServiceRegister::getService(InlinePaymentService::class));

        // Assert
        self::assertSame($listener, $paymentPageListener);
        self::assertSame($listener, $inlinePaymentListener);
    }

    /**
     * @param object $service
     *
     * @return PaymentResourceListener
     */
    private function listenerOf(object $service): PaymentResourceListener
    {
        $property = new ReflectionProperty($service, 'paymentResourceListener');
        $property->setAccessible(true);

        return $property->getValue($service);
    }
}

/**
 * Class TestBootstrapComponent.
 *
 * @package Unzer\Core\Tests\BusinessLogic
 */
class TestBootstrapComponent extends BootstrapComponent
{
    /**
     * @return void
     */
    public static function bootServices(): void
    {
        static::initServices();
    }
}

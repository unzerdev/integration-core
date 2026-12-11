<?php

namespace Unzer\Core\BusinessLogic\Domain\Connection\Exceptions;

use Throwable;
use Unzer\Core\BusinessLogic\Domain\Translations\Exceptions\BaseTranslatableException;
use Unzer\Core\BusinessLogic\Domain\Translations\Model\TranslatableLabel;

/**
 * Class EncryptionFailedException.
 *
 * Thrown when the integration's encryptor fails while encrypting or decrypting connection settings.
 *
 * @package Unzer\Core\BusinessLogic\Domain\Connection\Exceptions
 */
class EncryptionFailedException extends BaseTranslatableException
{
    /**
     * @param TranslatableLabel $translatableLabel
     * @param Throwable|null $previous
     */
    public function __construct(TranslatableLabel $translatableLabel, Throwable $previous = null)
    {
        $this->code = 500;

        parent::__construct($translatableLabel, $previous);
    }
}

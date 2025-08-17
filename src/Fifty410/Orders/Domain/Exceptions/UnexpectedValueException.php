<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Orders\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerGroupDTO;
use Lightit\Fifty410\Orders\Domain\DataTransferObjects\ErrorDTO;
use Lightit\Fifty410\Orders\Domain\Enums\ErrorType;
use Lightit\Shared\Domain\Contracts\ReportableMessageInterface;
use Symfony\Component\HttpFoundation\Response;

final class UnexpectedValueException extends HttpException implements ReportableMessageInterface
{
    protected $errorCode = 'unexpected_value';

    protected $message = 'Unexpected value';

    protected $status = Response::HTTP_UNPROCESSABLE_ENTITY;

    public function __construct(
        private readonly FormAnswerGroupDTO $formAnswerGroupDTO,
        private readonly string $details,
    ) {
        parent::__construct($this->message, []);
    }

    public function getError(): ErrorDTO
    {
        return new ErrorDTO(
            type: ErrorType::FormatValidation,
            formAnswerGroupDTO: $this->formAnswerGroupDTO,
            details: $this->details,
        );
    }
}

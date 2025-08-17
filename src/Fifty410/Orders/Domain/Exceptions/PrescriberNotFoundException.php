<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Orders\Domain\Exceptions;

use Flugg\Responder\Exceptions\Http\HttpException;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\FormAnswerGroupDTO;
use Lightit\Fifty410\Orders\Domain\DataTransferObjects\ErrorDTO;
use Lightit\Fifty410\Orders\Domain\Enums\ErrorType;
use Lightit\Shared\Domain\Contracts\ReportableMessageInterface;
use Symfony\Component\HttpFoundation\Response;

final class PrescriberNotFoundException extends HttpException implements ReportableMessageInterface
{
    protected $message = 'Prescriber not found.';

    protected $status = Response::HTTP_NOT_FOUND;

    protected $errorCode = 'prescriber_not_found';

    public function __construct(
        private readonly FormAnswerGroupDTO $formAnswerGroupDTO,
    ) {
        parent::__construct($this->message, []);
    }

    public function getError(): ErrorDTO
    {
        return new ErrorDTO(
            type: ErrorType::System,
            formAnswerGroupDTO: $this->formAnswerGroupDTO,
            details: 'The prescriber information is missing. Please ensure a valid prescriber was selected.'
        );
    }
}

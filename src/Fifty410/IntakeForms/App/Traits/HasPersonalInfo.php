<?php

declare(strict_types=1);

namespace Lightit\Fifty410\IntakeForms\App\Traits;

use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\PersonalInfoDTO;

trait HasPersonalInfo
{
    private const NANP_PHONE_NUMBER_PATTERN = '/^\+1[2-9][0-9]{2}[2-9][0-9]{6}$/';

    private const PERSONAL_INFO = 'personal_info.';

    public const FIRST_NAME = self::PERSONAL_INFO . 'first_name';

    public const LAST_NAME = self::PERSONAL_INFO . 'last_name';

    public const EMAIL = self::PERSONAL_INFO . 'email';

    public const PHONE_NUMBER = self::PERSONAL_INFO . 'phone_number';

    public const DOB = self::PERSONAL_INFO . 'date_of_birth';

    public const GENDER = self::PERSONAL_INFO . 'gender';

    public function personalInfoRules(): array
    {
        return [
            self::FIRST_NAME => ['required', 'string', 'max:255'],
            self::LAST_NAME => ['required', 'string', 'max:255'],
            self::PHONE_NUMBER => ['required', 'string', 'regex:' . self::NANP_PHONE_NUMBER_PATTERN],
            self::DOB => [
                'required',
                Rule::date()
                    ->format('Y-m-d')
                    ->before(now()->subYears(18)->format('Y-m-d'))
                    ->after(now()->subYears(100)->format('Y-m-d')),
            ],
            self::GENDER => ['required', 'string', Rule::in('Male', 'Female')],
            self::EMAIL => ['required', Rule::email()->preventSpoofing()],
        ];
    }

    public function toPersonalInfoDto(): PersonalInfoDTO
    {
        return new PersonalInfoDto(
            firstName: $this->string(self::FIRST_NAME)->toString(),
            lastName: $this->string(self::LAST_NAME)->toString(),
            dob: new Carbon($this->date(self::DOB)),
            phoneNumber: $this->string(self::PHONE_NUMBER)->toString(),
            gender: $this->string(self::GENDER)->toString(),
            email: $this->string(self::EMAIL)->toString(),
        );
    }
}

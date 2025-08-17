<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Patients\App\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Lightit\Fifty410\Patients\Domain\Actions\ListLicensedStatesAction;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\AddressDTO;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\UpdatePatientDTO;
use Lightit\Fifty410\Patients\Domain\Enums\Gender;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

final class UpdatePatientRequest extends FormRequest
{
    public const FIRST_NAME = 'firstName';

    public const LAST_NAME = 'lastName';

    public const GENDER = 'gender';

    public const DATE_OF_BIRTH = 'dateOfBirth';

    public const PHONE_NUMBER = 'phoneNumber';

    public const ADDRESS = 'address';

    public const ADDRESS_STREET = self::ADDRESS . '.street';

    public const ADDRESS_CITY = self::ADDRESS . '.city';

    public const ADDRESS_STATE = self::ADDRESS . '.state';

    public const ADDRESS_ZIP = self::ADDRESS . '.zipCode';

    public const ADDRESS_COUNTRY = self::ADDRESS . '.country';

    public const ADDRESS_APARTMENT_UNIT = self::ADDRESS . '.apartmentUnit';

    public const USA_IDS = ['US', 'USA', 'United States'];

    public const MINIMUM_PATIENT_AGE = 18;

    public const STATES_CACHE_TTL = 86400; // 1 day

    public function rules(): array
    {
        return [
            self::FIRST_NAME => ['required', 'string', 'max:50'],
            self::LAST_NAME => ['required', 'string', 'max:50'],
            self::DATE_OF_BIRTH => [
                'required',
                'string',
                Rule::date()->format('Y-m-d')
                    ->beforeOrEqual(Carbon::now()->subYears(self::MINIMUM_PATIENT_AGE)->format('Y-m-d')),

            ],
            self::PHONE_NUMBER => ['required', 'string', 'regex:' . Patient::PHONE_NUMBER_PATTERN],
            self::GENDER => ['required', Rule::enum(Gender::class)],

            self::ADDRESS => ['required', 'array'],
            self::ADDRESS_STREET => ['required', 'string', 'max:80'],
            self::ADDRESS_CITY => ['required', 'string', 'max:80'],
            self::ADDRESS_STATE => ['required', 'string', Rule::in($this->getAllowedStates())],
            self::ADDRESS_ZIP => ['required', 'string', 'regex:' . Patient::USA_ZIP_CODE_PATTERN],
            self::ADDRESS_COUNTRY => ['required', 'string', Rule::in(self::USA_IDS)],
            self::ADDRESS_APARTMENT_UNIT => ['nullable', 'string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            self::DATE_OF_BIRTH . '.before_or_equal' => 'You have to be over ' . self::MINIMUM_PATIENT_AGE . ' years old!',
            self::PHONE_NUMBER . '.regex' => 'Phone number must follow the NANP US format (e.g., (123) 456-7890).',
            self::GENDER . '.Illuminate\Validation\Rules\Enum' => 'Gender must be one of ' . implode(
                ', ',
                Gender::values(),
            ) . '.',

            self::ADDRESS_STATE . '.in' => 'Sorry! We are not licensed in that state yet.',
            self::ADDRESS_ZIP . '.regex' => 'The ZIP code must be in a valid US format (e.g., 12345 or 12345-6789).',
            self::ADDRESS_COUNTRY . '.in' => 'The country must be United States (e.g., ' . implode(
                ', ',
                self::USA_IDS,
            ) . ').',
        ];
    }

    public function toDto(
        string $patientEhrId,
    ): UpdatePatientDTO {
        /** @var Carbon $dob */
        $dob = $this->date(self::DATE_OF_BIRTH);
        /** @var Gender $gender */
        $gender = $this->enum(self::GENDER, Gender::class);

        /** @var AddressDTO $address */
        $address = new AddressDTO(
            street: $this->string(self::ADDRESS_STREET)->toString(),
            city: $this->string(self::ADDRESS_CITY)->toString(),
            state: $this->string(self::ADDRESS_STATE)->toString(),
            zipCode: $this->string(self::ADDRESS_ZIP)->toString(),
            country: $this->string(self::ADDRESS_COUNTRY)->toString(),
            apartmentUnit: $this->stringOrNull(self::ADDRESS_APARTMENT_UNIT),
        );

        return new UpdatePatientDTO(
            id: $patientEhrId,
            firstName: $this->string(self::FIRST_NAME)->toString(),
            lastName: $this->string(self::LAST_NAME)->toString(),
            phoneNumber: $this->string(self::PHONE_NUMBER)->toString(),
            dateOfBirth: $dob,
            gender: $gender,
            address: $address,
        );
    }

    private function stringOrNull(string $key): string|null
    {
        return $this->filled($key) ? $this->string($key)->toString() : null;
    }

    /**
     * @return string[]
     */
    private static function getAllowedStates(): array
    {
        /** @var string[] $stateCodes */
        $stateCodes = Cache::remember('allowed_states', self::STATES_CACHE_TTL, static function () {
            /** @var ListLicensedStatesAction $listStatesAction */
            $listStatesAction = App::make(ListLicensedStatesAction::class);

            return $listStatesAction->execute()
                ->pluck('code')
                ->toArray();
        });

        return $stateCodes;
    }
}

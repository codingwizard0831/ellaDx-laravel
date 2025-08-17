<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Mutation;
use GraphQL\Query;
use GraphQL\RawObject;
use GraphQL\Variable;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Payment\Domain\Contracts\SuperbillServiceInterface;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\CreateSuperbillDTO;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\SuperbillDTO;
use RuntimeException;

/**
 * @phpstan-import-type HealthieUser from EHRPatientService
 *
 * @phpstan-type HealthieSuperBill array{id:string, amount_paid: string, dietitian_id: string, status:string, updated_at: string, patient: HealthieUser}
 */
final readonly class EHRSuperbillService implements SuperbillServiceInterface
{
    public const FULLY_PAID_INVOICE = 'Fully Paid';

    use InteractWithPatientDto;
    use InteractWithSuperbillDTO;

    public function __construct(private HealthieClient $healthieClient)
    {
    }

    public function createSuperbill(CreateSuperbillDTO $dto): SuperbillDto
    {
        $mutation = (new Mutation('createSuperBill'))
            ->setVariables(([
                new Variable('input', 'createSuperBillInput', true),
            ]))
            ->setArguments(['input' => '$input'])
            ->setSelectionSet([
                (new Query('superBill'))
                    ->setSelectionSet($this->superbillFields()),
            ]);

        $patient = $dto->patient;
        $address = $patient->address ?? throw new RuntimeException('Patient address is required to generate superbill');
        $provider = $dto->provider;

        $placeOfServiceId = Config::string('healthie.superbill.place_of_service_id');
        $icdCodeId = Config::string('healthie.superbill.icd_code_id');

        $serviceDate = now()->format('Y-m-d');
        $price = (string) ($dto->priceInCents / 100);
        /** @var array{superBill: HealthieSuperBill} $result */
        $result = $this->healthieClient->makeRequest($mutation, [
            'input' => [
                'amount_paid' => $price,
                'dietitian_id' => $provider->id,
                'cpt_codes_super_bills' => [],
                'icd_codes_super_bills' => [['icd_code_id' => $icdCodeId]],
                'service_date' => $serviceDate,
                'place_of_service_id' => (int) $placeOfServiceId,
                'patient_id' => $patient->id,
                'location_id' => $address->id,
                'status' => self::FULLY_PAID_INVOICE,
                'patient_location' => [
                    'id' => $address->id,
                    'line1' => $address->street,
                    'line2' => $address->apartmentUnit ?? '',
                    'city' => $address->city,
                    'state' => $address->state,
                    'zip' => $address->zipCode,
                    'country' => $address->country,
                ],
                'receipt_line_items' => [
                    [
                        'description' => 'GLP-1 Weight Management Treatment',
                        'previous_price' => $price,
                        'created_at' => $serviceDate,
                    ],
                ],
                'patient_dob' => $patient->dateOfBirth,
                'patient_name' => "$patient->firstName $patient->lastName",
                'patient_phone' => $patient->phoneNumber,
                'provider_name' => "$provider->firstName $provider->lastName",
                'prov_phone' => $provider->phoneNumber,
                'prov_email' => $provider->email,
                'prov_city' => $provider->address->city,
                'prov_line1' => $provider->address->street,
                'prov_line2' => '',
                'prov_state' => $provider->address->state,
                'prov_zip' => $provider->address->zipCode,
            ],
        ])['createSuperBill'];

        return $this->toSuperbillDto($result['superBill']);
    }

    public function getSuperbillById(string $ehrSuperbillId): SuperbillDTO|null
    {
        $query = (new Query('superBill'))
            ->setArguments([
                'id' => $ehrSuperbillId,
            ])
            ->setSelectionSet(
                $this->superbillFields(),
            );

        /** @var HealthieSuperBill|array{} $response */
        $response = $this->healthieClient->makeRequest($query, key: 'superBill');

        return $response ? $this->toSuperbillDto($response) : null;
    }

    public function listSuperbillsForPatient(string $ehrPatientId, int $pageSize, int $offset): array
    {
        $superbills = (new Query('superBills'))
            ->setArguments([
                'client_id' => $ehrPatientId,
                'status' => 'Fully Paid',
                'order_by' => new RawObject('SERVICE_DATE_DESC'),

                'page_size' => $pageSize,
                'offset' => $offset,
            ])
            ->setSelectionSet(
                $this->superbillFields(),
            );

        $count = (new Query('superBillsCount'))
            ->setArguments([
                'client_id' => $ehrPatientId,
                'status' => 'Fully Paid',
            ]);

        $query = (new Query())
            ->setSelectionSet([$superbills, $count]);

        /** @var array{ superBillsCount: int, superBills: HealthieSuperBill[] } */
        $result = $this->healthieClient->makeRequest($query);

        return [
            'total' => $result['superBillsCount'],
            'superbills' => array_map(fn ($superBill) => $this->toSuperbillDto($superBill), $result['superBills']),
        ];
    }

    public function download(string $superbillId): Response
    {
        $baseUrl = Config::string('services.healthie.api_base_url');

        return $this->healthieClient->getHttpClient()
            ->withHeaders(['Accept' => 'application/pdf'])
            ->get("{$baseUrl}/super_bills/{$superbillId}.pdf");
    }
}

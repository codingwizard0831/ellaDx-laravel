<?php

declare(strict_types=1);


use Database\Factories\PatientFactory;

dataset('patient', [
    fn () => PatientFactory::new()->createOne(),
]);

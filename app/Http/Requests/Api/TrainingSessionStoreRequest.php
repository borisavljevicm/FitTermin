<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\TrainingSessionStoreRequest as WebTrainingSessionStoreRequest;

/**
 * API koristi ista pravila validacije kao web forma.
 */
class TrainingSessionStoreRequest extends WebTrainingSessionStoreRequest {}

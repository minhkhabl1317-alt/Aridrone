<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Diagnosis;

final class DiagnosisController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            $this->redirect('login');
        }
        $this->render('diagnosis', ['pageTitle' => 'AI chẩn đoán', 'result' => null]);
    }

    public function analyze(): void
    {
        if (!Auth::check()) {
            $this->redirect('login');
        }
        $symptom = trim((string) ($_POST['symptom'] ?? ''));
        $model = trim((string) ($_POST['model'] ?? 'DJI Agras T40'));
        $errorCode = trim((string) ($_POST['error_code'] ?? ''));
        $duration = trim((string) ($_POST['duration'] ?? ''));
        $environment = trim((string) ($_POST['environment'] ?? ''));
        $behavior = trim((string) ($_POST['behavior'] ?? ''));
        $location = trim((string) ($_POST['location'] ?? ''));
        $latitudeValue = $_POST['latitude'] ?? null;
        $longitudeValue = $_POST['longitude'] ?? null;
        $coordinatesValid = is_numeric($latitudeValue) && is_numeric($longitudeValue)
            && (float) $latitudeValue >= -90 && (float) $latitudeValue <= 90
            && (float) $longitudeValue >= -180 && (float) $longitudeValue <= 180
            && ((float) $latitudeValue !== 0.0 || (float) $longitudeValue !== 0.0);
        $latitude = $coordinatesValid ? (float) $latitudeValue : 0.0;
        $longitude = $coordinatesValid ? (float) $longitudeValue : 0.0;

        $result = Diagnosis::analyze($symptom, $model, $errorCode, [
            'duration' => $duration,
            'environment' => $environment,
            'behavior' => $behavior,
            'location' => $location,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]);
        $_SESSION['diagnosis_result'] = $result;
        $this->render('diagnosis', [
            'pageTitle' => 'AI chẩn đoán',
            'result' => $result,
            'latitude' => $coordinatesValid ? $latitude : '',
            'longitude' => $coordinatesValid ? $longitude : '',
            'symptom' => $symptom,
            'model' => $model,
            'errorCode' => $errorCode,
            'duration' => $duration,
            'environment' => $environment,
            'behavior' => $behavior,
            'location' => $location,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]);
    }
}

<?php
/**
 * skip.zip – PHP helper for ZIP / postal code lookup
 * https://github.com/peeerpioneers/Skip-to-Zip
 *
 * Use this when you want the lookup to happen on the server
 * (e.g. protect rate limits, log usage, or avoid CORS concerns).
 *
 * Requires PHP 7.4+ with curl or allow_url_fopen.
 */

declare(strict_types=1);

class SkipZip
{
    private string $countryCode;
    private int $timeout;

    public function __construct(string $countryCode = 'us', int $timeout = 5)
    {
        $this->countryCode = strtolower($countryCode);
        $this->timeout = $timeout;
    }

    /**
     * Look up a postal code.
     *
     * @return array|null  Normalized data or null if not found / error
     */
    public function lookup(string $postal): ?array
    {
        $postal = trim($postal);
        if ($postal === '' || strlen($postal) < 3) {
            return null;
        }

        $url = sprintf(
            'https://api.zippopotam.us/%s/%s',
            rawurlencode($this->countryCode),
            rawurlencode($postal)
        );

        $json = $this->httpGet($url);
        if ($json === null) {
            return null;
        }

        $data = json_decode($json, true);
        if (!is_array($data) || empty($data['places'][0])) {
            return null;
        }

        $place = $data['places'][0];

        return [
            'postal'          => $data['post code'] ?? $postal,
            'city'            => $place['place name'] ?? '',
            'state'           => $place['state'] ?? '',
            'state_abbr'      => $place['state abbreviation'] ?? '',
            'country'         => $data['country'] ?? '',
            'country_abbr'    => $data['country abbreviation'] ?? '',
            'latitude'        => $place['latitude'] ?? null,
            'longitude'       => $place['longitude'] ?? null,
            'raw'             => $data,
        ];
    }

    /**
     * Simple HTTP GET (prefers curl, falls back to file_get_contents).
     */
    private function httpGet(string $url): ?string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => $this->timeout,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_USERAGENT      => 'skip.zip/1.0 (PHP)',
            ]);
            $body = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return ($code === 200 && is_string($body)) ? $body : null;
        }

        // Fallback
        $ctx = stream_context_create([
            'http' => [
                'timeout' => $this->timeout,
                'header'  => "User-Agent: skip.zip/1.0 (PHP)\r\n",
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        return is_string($body) ? $body : null;
    }
}

// ---------------------------------------------------------------------------
// Tiny JSON endpoint example (save as api.php or include this file)
// ---------------------------------------------------------------------------
if (php_sapi_name() !== 'cli' && basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'skip-zip.php') {
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *'); // tighten in production

    $postal   = $_GET['zip'] ?? $_GET['postal'] ?? '';
    $country = $_GET['country'] ?? 'us';

    $skip = new SkipZip($country);
    $result = $skip->lookup($postal);

    if ($result === null) {
        http_response_code(404);
        echo json_encode(['error' => 'not_found']);
        exit;
    }

    // Return only the fields most forms need
    echo json_encode([
        'city'         => $result['city'],
        'state'        => $result['state_abbr'] ?: $result['state'],
        'country'      => $result['country'],
        'country_abbr' => $result['country_abbr'],
        'lat'          => $result['latitude'],
        'lng'          => $result['longitude'],
    ]);
}

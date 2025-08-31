<?php

namespace App\Entities;

use DomainException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use InvalidArgumentException;

/**
 * Class JwtToken The entity class for the JWT token.
 * @package App\Entities
 */
class JwtToken
{
    /**
     * @var string $alg The algorithm used to sign the token.
     */
    protected string $alg;

    /**
     * @var string $typ The type of the token.
     */
    protected string $typ;

    /**
     * @var array $payload The payload of the token.
     */
    protected array $payload;

    /**
     * @var int $accessTokenTtl The access token time to live.
     */
    protected $accessTokenTtl;

    /**
     * @var int $refreshTokenTtl The refresh token time to live.
     */
    protected $refreshTokenTtl;

    /**
     * Create a new class instance.
     * @param string $sub  The subject of the token.
     * @param array $scopes The scopes of the token.
     * @throws InvalidArgumentException If the JWT_ALG environment variable is not set.
     */
    public function __construct(
        string $sub,
        /**
         * @var array $scopes The scopes of the token.
         */
        protected array $scopes = [],
    ) {
        $this->alg = env('JWT_ALG', 'HS256');
        $this->typ = 'JWT';
        $time      = time();

        $this-> accessTokenTtl  = env('JWT_ACCESS_TOKEN_TTL', 15 * 60);
        $this-> refreshTokenTtl = env('JWT_REFRESH_TOKEN_TTL', 7 * 24 * 3600);

        $this->payload = [
            'iss' => env('JWT_ISS') ?? env('APP_NAME'),
            'exp' => $time + $this->accessTokenTtl, // 15 seconds
            'iat' => $time,
            'nbf' => $time,
            'sub' => $sub,
        ];
        $this->setScopes($scopes);
    }

    /**
     * Parse a token string and return a Token object
     * @param string $token
     * @return Token|null
     * @throws InvalidArgumentException
     */
    public static function parse(string $token, $type = 'access'): ?static
    {
        $secret = $type === 'access' ? env('JWT_SECRET') : env('JWT_REFRESH_SECRET');
        $key    = new Key($secret, env('JWT_ALG', 'HS256'));
        $data   = null;

        try {
            $data = JWT::decode($token, $key);
        } catch (\Exception $e) {
            return null;
        }

        $token          = new static($data->sub);
        $token->payload = (array) $data;
        return $token;
    }

    public function getHeader(): array
    {
        return [
            'alg' => $this->alg,
            'typ' => $this->typ,
        ];
    }

    public function getPayload(): array
    {
        return $this->payload;
    }

    public function __toString(): string
    {
        return json_encode($this->getHeader()) . '.' . json_encode($this->getPayload());
    }


    /**
     * Refresh the token
     * @return static  The refreshed token
     */
    public function refresh(): static
    {
        $time = time();
        $this->setIssuedAt($time);
        $this->setExpiration($time + $this->accessTokenTtl);
        return $this;
    }

    /**
     * Generate an access token
     * @return string The access token
     */
    public function generateAccessToken(): string
    {
        $payload               = $this->getPayload();
        $payload['token_type'] = 'access';
        return JWT::encode($payload, env('JWT_SECRET'), $this->alg);
    }

    /**
     * Generate a refresh token based on the current token
     * @return string The refresh token
     */
    public function generateRefreshToken(): string
    {
        $payload               = $this->getPayload();
        $payload['token_type'] = 'refresh';
        $time                  = time();
        $payload['exp']        = $time + $this->refreshTokenTtl;
        $payload['iat']        = $time;
        $payload['nbf']        = $time;
        return JWT::encode($payload, env('JWT_REFRESH_SECRET'), $this->alg);
    }

    public function getIssuer(): ?string
    {
        return $this->payload['iss'] ?? null;
    }

    public function getSubject(): ?string
    {
        return $this->payload['sub'] ?? null;
    }

    public function getAudience(): ?string
    {
        return $this->payload['aud'] ?? null;
    }

    public function getIssuedAt(): int
    {
        return $this->payload['iat'] ?? 0;
    }

    public function getExpiration(): int
    {
        return $this->payload['exp'] ?? 0;
    }

    public function getScopes(): array
    {
        return explode(' ', $this->payload['scopes'] ?? '');
    }

    public function setIssurer(string $iss): static
    {
        $this->payload['iss'] = $iss;
        return $this;
    }

    public function setSubject(string $sub): static
    {
        $this->payload['sub'] = $sub;
        return $this;
    }

    public function setAudience(string $aud): static
    {
        $this->payload['aud'] = $aud;
        return $this;
    }

    public function setIssuedAt(int $iat): static
    {
        $this->payload['iat'] = $iat;
        return $this;
    }

    public function setExpiration(int $exp): static
    {
        $this->payload['exp'] = $exp;
        return $this;
    }

    public function setScopes(array $scopes): static
    {
        $this->payload['scopes'] = implode(' ', $scopes);
        return $this;
    }

    public function get(string $key): ?string
    {
        return $this->payload[$key] ?? null;
    }

    public function set(string $key, string $value): static
    {
        $this->payload[$key] = $value;
        return $this;
    }
}

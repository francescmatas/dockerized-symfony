<?php

namespace App\Infrastructure\Security;

use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\UnencryptedToken;

class JwtValidator
{
    private Configuration $config;

    public function __construct(string $jwtSecret)
    {
        $this->config = Configuration::forSymmetricSigner(
            new \Lcobucci\JWT\Signer\Hmac\Sha256(),
            \Lcobucci\JWT\Signer\Key\InMemory::plainText($jwtSecret)
        );
    }

    public function validate(string $jwt): ?string
    {
        try {
            $token = $this->config->parser()->parse($jwt);
            assert($token instanceof UnencryptedToken);

            $constraints = $this->config->validationConstraints();
            if (!$this->config->validator()->validate($token, ...$constraints)) {
                return null;
            }

            return $token->claims()->get('sub');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
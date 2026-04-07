<?php

namespace App\Infrastructure\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\HttpFoundation\Request;

class JwtCookieAuthenticator extends AbstractAuthenticator
{
    public function __construct(private JwtValidator $jwtValidator) {}

    public function authenticate(Request $request): SelfValidatingPassport
    {
        $jwt = $request->cookies->get('token');

        if (!$jwt) {
            return new SelfValidatingPassport(new UserBadge('anon'));
        }

        $userId = $this->jwtValidator->validate($jwt);
        if (!$userId) {
            throw new CustomUserMessageAuthenticationException('JWT inválido');
        }

        return new SelfValidatingPassport(new UserBadge($userId));
    }

    public function supports(Request $request): ?bool
    {
        return $request->getPathInfo() === '/api/orders' && $request->isMethod('POST');
    }

    public function onAuthenticationSuccess(Request $request, \Symfony\Component\Security\Core\Authentication\Token\TokenInterface $token, string $firewallName): ?JsonResponse
    {
        return null;
    }

    public function onAuthenticationFailure(Request $request, \Symfony\Component\Security\Core\Exception\AuthenticationException $exception): ?JsonResponse
    {
        return null;
    }
}
<?php

namespace App\Security;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use League\OAuth2\Client\Provider\GoogleUser;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\CustomCredentials;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class GoogleAuthenticator extends AbstractAuthenticator
{
    private ClientRegistry $clientRegistry;
    private EntityManagerInterface $em;
    private RouterInterface $router;

    public function __construct(ClientRegistry $clientRegistry, EntityManagerInterface $em, RouterInterface $router)
    {
        $this->clientRegistry = $clientRegistry;
        $this->em = $em;
        $this->router = $router;
    }

    public function supports(Request $request): ?bool
    {
        return $request->getPathInfo() === '/connect/google/check' && $request->isMethod('GET');
    }

    public function authenticate(Request $request): Passport
    {
        $credentials = $this->fetchAccessToken($this->getGoogleClient());

        return new Passport(
            new UserBadge($credentials->getToken(), function() use ($credentials) {
                /** @var GoogleUser $googleUser */
                $googleUser = $this->getGoogleClient()->fetchUserFromToken($credentials);
                $email = $googleUser->getEmail();

                $user = $this->em->getRepository(Utilisateur::class)->findOneBy(['email' => $email]);

                if (!$user) {
                    // Créer un nouvel utilisateur si inexistant
                    $user = new Utilisateur();
                    $user->setEmail($googleUser->getEmail());
                    $user->setNom($googleUser->getName());
                    $user->setRole('Étudiant'); // Définit le rôle comme Étudiant par défaut
                    $this->em->persist($user);
                    $this->em->flush();
                }

                // Vérification du rôle de l'utilisateur
                if ($user->getRole() !== 'Étudiant') {
                    throw new AuthenticationException('Vous devez être un étudiant pour vous connecter via Google.');
                }

                return $user;
            }),
            new CustomCredentials(
                function($credentials, UserInterface $user) {
                    return true; // Le rôle Étudiant est vérifié ci-dessus
                },
                $credentials
            )
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        // Rediriger vers le tableau de bord étudiant
        return new RedirectResponse($this->router->generate('studentdashboard'));
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        // En cas d'échec de l'authentification, rediriger vers la page de connexion
        return new RedirectResponse('/login');
    }

    private function getGoogleClient()
    {
        return $this->clientRegistry->getClient('google');
    }

    private function fetchAccessToken($client)
    {
        return $client->getAccessToken();
    }
}
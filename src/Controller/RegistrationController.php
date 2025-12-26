<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class RegistrationController extends AbstractController
{
    private function sendRegistrationEmail(MailerInterface $mailer, Utilisateur $user): void
    {
        $email = (new Email())
            ->from('yassine.besbes@enis.tn') // Replace with your valid email
            ->to($user->getEmail())
            ->subject('Confirmation d\'inscription')
            ->html('
                <div style="background-color: #d4edda; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center;">
                    <h2 style="font-family: Arial, sans-serif; color: #28a745; font-size: 32px; margin-bottom: 20px;">Bienvenue parmi nous !</h2>
                    <p style="font-family: Arial, sans-serif; font-size: 18px; color: #333;">On est heureux de vous voir parmi nous. Vous êtes toujours le bienvenu.</p>
                    <div style="margin-top: 20px;">
                        <a href="#" style="font-size: 18px; text-decoration: none; background-color: #28a745; color: white; padding: 12px 25px; border-radius: 5px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);">Découvrez plus</a>
                    </div>
                </div>
            ');

        $mailer->send($email);
    }
    

    #[Route('/register-choice', name: 'app_register_choice')]
    public function registerChoice(): Response
    {
        return $this->render('registration/choice.html.twig');
    }

    #[Route('/register-student', name: 'app_register_student')]
    public function registerStudent(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager,
        MailerInterface $mailer
    ): Response {
        $user = new Utilisateur();

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $hashedPassword = $passwordHasher->hashPassword($user, $form->get('plainPassword')->getData());
            $user->setPassword($hashedPassword);
            $user->setRoles(['ROLE_STUDENT']);

            $entityManager->persist($user);
            $entityManager->flush();

            $this->sendRegistrationEmail($mailer, $user);

            return $this->redirectToRoute('app_login');
        }

        return $this->render('front/gestionuser/signup.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    #[Route('/register-teacher', name: 'app_register_teacher')]
    public function registerTeacher(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager,
        MailerInterface $mailer
    ): Response {
        $user = new Utilisateur();

        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $hashedPassword = $passwordHasher->hashPassword($user, $form->get('plainPassword')->getData());
            $user->setPassword($hashedPassword);
            $user->setRoles(['ROLE_TEACHER']);

            $entityManager->persist($user);
            $entityManager->flush();

            $this->sendRegistrationEmail($mailer, $user);

            return $this->redirectToRoute('app_login');
        }

        return $this->render('front/gestionuser/teachersignup.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    #[Route(path: '/SignupUserJson', name: 'app_SignupUserJson')]
    public function SignupjsonUser(
        Request $req,
        NormalizerInterface $normalizer,
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $entityManager,
        MailerInterface $mailer
    ): Response {
        $utilisateur = new Utilisateur();
        $utilisateur->setEmail($req->get('email'));
        $utilisateur->setPassword(
            $userPasswordHasher->hashPassword(
                $utilisateur,
                $req->get('password')
            )
        );
        $utilisateur->setNom($req->get('nom'));
        $utilisateur->setPrenomUser($req->get('prenomUser'));
        $utilisateur->setRoles($req->get('role'));
        $utilisateur->setIsActif(true);
        $utilisateur->setDateInscri(new \DateTime());

        $entityManager->persist($utilisateur);
        $entityManager->flush();

        $this->sendRegistrationEmail($mailer, $utilisateur);

        $json = $normalizer->normalize($utilisateur, 'json');
        return new JsonResponse($json);
    }
}
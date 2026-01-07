<?php

namespace App\Controller;

use App\Entity\DemandeRdv;
use App\Repository\DemandeRdvRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class PatientController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('patient/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/patient/dashboard', name: 'patient_dashboard')]
    public function dashboard(DemandeRdvRepository $demandeRdvRepository): Response
    {
        $patient = $this->getUser();
        $demandes = $demandeRdvRepository->findBy(['Patient' => $patient]);

        return $this->render('patient/dashboard.html.twig', [
            'patient' => $patient,
            'demandes' => $demandes,
        ]);
    }

    #[Route('/patient/faire-demande', name: 'patient_faire_demande')]
    public function faireDemande(Request $request, EntityManagerInterface $em, \App\Service\DemandeIdGenerator $idGenerator): Response
    {
        // Générer l'ID avant l'affichage du formulaire
        $demandeId = $idGenerator->generate();

        if ($request->isMethod('POST')) {
            $type = $request->request->get('type');
            $specialite = $request->request->get('specialite');
            $demandeIdFromForm = $request->request->get('demande_id');

            $demande = new DemandeRdv();
            $demande->setType($type);
            $demande->setSpecialite($specialite);
            $demande->setPatient($this->getUser());
            $demande->setDemandeId($demandeIdFromForm);

            $em->persist($demande);
            $em->flush();

            $this->addFlash('success', 'Votre demande de RDV a été enregistrée avec succès! ID: ' . $demande->getDemandeId());
            return $this->redirectToRoute('patient_dashboard');
        }

        return $this->render('patient/faire_demande.html.twig', [
            'demande_id' => $demandeId
        ]);
    }

    #[Route('/patient/demande/{id}/valider', name: 'patient_valider_demande')]
    public function validerDemande(DemandeRdv $demande, EntityManagerInterface $em): Response
    {
        // Vérifier que la demande appartient au patient connecté
        if ($demande->getPatient() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        // Logique de validation (vous pouvez ajouter un champ 'status' dans DemandeRdv si nécessaire)
        $this->addFlash('success', 'Demande validée avec succès!');
        
        return $this->redirectToRoute('patient_dashboard');
    }
}

<?php

namespace App\Controller;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class UserController extends AbstractController
{
    #[Route('/api/users', name: 'api_users_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): JsonResponse
    {
        $users = $userRepository->findAll();

        $data = [];

        foreach ($users as $user) {
            $data[] = [
                'id' => $user->getId(),
                'firstName' => $user->getFirstName(),
                'lastName' => $user->getLastName(),
                'email' => $user->getEmail(),
                'age' => $user->getAge(),
                'createdAt' => $user->getCreatedAt()?->format('Y-m-d H:i:s'),
            ];
        }
        return $this->json($data);
    }

    //Create

    #[Route('/api/users', name: 'api_users_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        $data = json_decode($request->getContent(), true);
        $errors = [];

        if(empty($data['firstName'])) {
            $errors['firstName'] = 'First name is required';
        }
        if(empty($data['lastName'])) {
            $errors['lastName'] = 'Last name is required';
        }
        if(empty($data['email'])) {
            $errors['email'] = 'Email is required';
        }elseif(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email is not valid';
        }
        if(!isset($data['age'])) {
            $errors['age'] = 'Age is required';
        }elseif(!is_numeric($data['age']) || $data['age'] < 1) {
            $errors['age'] = 'Age must be a positive number';
        }

        if(!empty($errors)) {
            return $this->json([
                'errors' => $errors
            ], Response::HTTP_BAD_REQUEST);
        }

        $user = new User();
        $user->setFirstName($data['firstName']);
        $user->setLastName($data['lastName']);
        $user->setEmail($data['email']);
        $user->setAge($data['age']);
        $user->setCreatedAt(new \DateTimeImmutable());
        
        $entityManager->persist($user);
        $entityManager->flush();

        return $this->json([
        'message' => 'User created successfully',
        'id' => $user->getId()
        ], Response::HTTP_CREATED);

    }
    //Show
    #[Route('/api/users/{id}', name: 'api_users_show', methods: ['GET'])]
    public function show(int $id, UserRepository $userRepository):Response{
        $user = $userRepository->find($id);

        if(!$user){
            return $this->json([
                'message' => 'User not found'
            ], Response::HTTP_NOT_FOUND);
        }

        return $this->json([
            'id' => $user->getId(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'email' => $user->getEmail(),
            'age' => $user->getAge(),
            'createdAt' => $user->getCreatedAt()?->format('Y-m-d H:i:s'),
        ]);
    }

    //Update
    #[Route('/api/users/{id}', name: 'api_users_update', methods: ['PUT'])]
    public function update(int $id, Request $request, UserRepository $userRepository, EntityManagerInterface $entityManager): Response
    {
        $user = $userRepository->find($id);
        $data = json_decode($request->getContent(), true);
        $errors = [];

        if (!$user) {
            return $this->json([
                'message' => 'User not found'
            ], Response::HTTP_NOT_FOUND);
        }

        if (empty($data['firstName'])) {
            $errors['firstName'] = 'First name is required';
        }
        if (empty($data['lastName'])) {
            $errors['lastName'] = 'Last name is required';
        }
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email is not valid';
        }
        if (!isset($data['age'])) {
            $errors['age'] = 'Age is required';
        } elseif (!is_numeric($data['age']) || $data['age'] < 1) {
            $errors['age'] = 'Age must be a positive number';
        }

        if (!empty($errors)) {
            return $this->json([
                'errors' => $errors
            ], Response::HTTP_BAD_REQUEST);
        }

        $user->setFirstName($data['firstName']);
        $user->setLastName($data['lastName']);
        $user->setEmail($data['email']);
        $user->setAge($data['age']);
        
        $entityManager->flush();

        return $this->json([
            'message' => 'User updated successfully',
            'id' => $user->getId()
        ], Response::HTTP_OK);
    }

    // Delete
    #[Route('/api/users/{id}', name:'api_users_delete', methods:['DELETE'])]
    public function delete(int $id, UserRepository $userRepository, EntityManagerInterface $entityManager):Response
    {
        $user = $userRepository->find($id);
         if (!$user) {
            return $this->json([
                'message' => 'User not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $entityManager->remove($user);
        $entityManager->flush();

        return $this->json([
            'message' => 'User deleted successfully'
        ], Response::HTTP_OK);
    }


    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function search(Request $request, UserRepository $userRepository): Response
    {
        
        return $this->render('user/index.html.twig');
    }

}
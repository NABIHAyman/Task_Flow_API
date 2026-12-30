<?php

namespace App\Controller;

use App\Entity\Task;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/tasks', format: 'json')]
class TaskController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function list(TaskRepository $tasks): JsonResponse
    {
        return $this->json($tasks->findAll());
    }

    #[Route('/{id:task}', methods: ['GET'])]
    public function show(Task $task): JsonResponse
    {
        return $this->json($task);
    }

    #[Route('', methods: ['POST'])]
    public function create(#[MapRequestPayload] Task $task, EntityManagerInterface $em): JsonResponse
    {
        $em->persist($task);
        $em->flush();

        return $this->json($task, Response::HTTP_CREATED);
    }

    #[Route('/{id:task}', methods: ['PATCH'])]
    public function update(
        Task $task,
        Request $request,
        SerializerInterface $serializer,
        ValidatorInterface $validator,
        EntityManagerInterface $em,
    ): JsonResponse {
        $serializer->deserialize($request->getContent(), Task::class, 'json', [
            AbstractNormalizer::OBJECT_TO_POPULATE => $task,
        ]);

        $errors = $validator->validate($task);
        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $em->flush();

        return $this->json($task);
    }

    #[Route('/{id:task}', methods: ['DELETE'])]
    public function delete(Task $task, EntityManagerInterface $em): Response
    {
        $em->remove($task);
        $em->flush();

        return new Response(status: Response::HTTP_NO_CONTENT);
    }
}

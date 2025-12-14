<?php

namespace App\Controller\Payroll\Api;

use App\Service\LoggingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * Base CRUD Controller to be extended by specific entity controllers.
 */
abstract class BaseCrudController extends AbstractController
{
    protected EntityManagerInterface $em;
    protected ValidatorInterface $validator;
    private LoggingService $loggingService;

    public function __construct(EntityManagerInterface $em, ValidatorInterface $validator, LoggingService $loggingService)
    {
        $this->em = $em;
        $this->validator = $validator;
        $this->loggingService = $loggingService;
    }

    /**
     * @Route("", methods={"GET"})
     */
    public function list(): JsonResponse
    {
        $repository = $this->em->getRepository($this->getEntityClass());
        $items = $repository->findAll();

        return $this->json($items);
    }

    /**
     * @Route("/{id}", methods={"GET"})
     */
    public function get(int $id): JsonResponse
    {
        $item = $this->em->getRepository($this->getEntityClass())->find($id);

        if (!$item) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        return $this->json($item);
    }

    /**
     * @Route("", methods={"POST"})
     */
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $entity = $this->createEntity($data);

        $errors = $this->validator->validate($entity);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], 400);
        }

        $this->em->persist($entity);
        $this->em->flush();

        return $this->json($entity, 201);
    }

    /**
     * @Route("/{id}", methods={"PUT"})
     */
    public function update(int $id, Request $request): JsonResponse
    {
        $entity = $this->em->getRepository($this->getEntityClass())->find($id);

        if (!$entity) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $this->updateEntity($entity, $data);

        $errors = $this->validator->validate($entity);
        if (count($errors) > 0) {
            return new JsonResponse(['errors' => (string) $errors], 400);
        }

        $this->em->flush();

        return $this->json($entity);
    }

    /**
     * @Route("/{id}", methods={"DELETE"})
     */
    public function delete(int $id): JsonResponse
    {
        $entity = $this->em->getRepository($this->getEntityClass())->find($id);

        if (!$entity) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        $this->em->remove($entity);
        $this->em->flush();

        return new JsonResponse(null, 204);
    }

    /**
     * Get the entity class for this controller.
     */
    abstract protected function getEntityClass(): string;

    /**
     * Create a new entity from the given data.
     */
    abstract protected function createEntity(array $data);

    /**
     * Update the given entity with the given data.
     */
    abstract protected function updateEntity($entity, array $data);

    protected function logAdjustment(string $field, $oldValue, $newValue, string $user): void
    {
        $this->loggingService->logManualAdjustment(
            $this->getEntityClass(),
            $this->getEntityId(),
            $field,
            $oldValue,
            $newValue,
            $user
        );
    }
}

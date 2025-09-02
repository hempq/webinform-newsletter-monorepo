<?php

declare(strict_types=1);

namespace App\Controller;

use App\Http\Request;
use App\Http\Response;
use App\Repository\SubscriberRepository;
use App\Validator\Validator;
use PDOException;

final class SubscriptionController
{
    /** @var \App\Repository\SubscriberRepository */
    private $repo;

    public function __construct(SubscriberRepository $repo)
    {
        $this->repo = $repo;
    }

    public function stats(Request $request): void
    {
        Response::json($this->repo->stats());
    }

    public function subscribe(Request $request): void
    {
        $data = $request->getBodyParams();
        $validated = Validator::validate($data);

        $name = $validated['name'] ?? '';
        $email = $validated['email'] ?? '';
        $errors = $validated['errors'] ?? [];

        if (!empty($errors)) {
            Response::json(['ok' => false, 'errors' => $errors], 422);
            return;
        }

        try {
            $this->repo->create($name, $email);
            Response::json(['ok' => true], 201);
        } catch (PDOException $e) {
            $duplicate = ($e->getCode() === '23000') || (strpos($e->getMessage(), 'Duplicate') !== false);
            $msg = $duplicate ? 'Ez az email már feliratkozott.' : 'Adatbázis hiba.';
            $code = $duplicate ? 409 : 500;
            Response::json(['ok' => false, 'errors' => ['email' => $msg]], $code);
        }
    }
}

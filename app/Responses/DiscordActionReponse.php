<?php

declare(strict_types=1);

namespace App\Responses;

use Illuminate\Http\Client\Response;

final readonly class DiscordActionReponse
{
    public function __construct(
        public mixed $data,
        public ?Response $response = null
    ) {}
}
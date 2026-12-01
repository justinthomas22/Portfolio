<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class TranslationController extends AbstractController
{
    #[Route('/api/translate', name: 'app_translate', methods: ['POST'])]
    # Gére la validation et l'organisation des textes à traduire 
    public function translate(Request $request, HttpClientInterface $httpClient): JsonResponse
    {
        $texts = $request->toArray()['texts'] ?? null;
        if (!is_array($texts) || $texts === [] || count($texts) > 100 || count(array_filter($texts, 'is_string')) !== count($texts)) {
            return $this->json(['error' => 'La liste de textes est invalide.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        if (array_sum(array_map('strlen', $texts)) > 5000) {
            return $this->json(['error' => 'La liste de textes est trop longue.'], JsonResponse::HTTP_REQUEST_ENTITY_TOO_LARGE);
        }

        $separator = 'QZXTRANSLATEDELIMITERXZQ';
        $translations = [];
        $batch = [];
        $batchLength = 0;

        foreach ($texts as $text) {
            if (strlen($text) > 450) {
                return $this->json(['error' => 'Un fragment de texte est trop long.'], JsonResponse::HTTP_REQUEST_ENTITY_TOO_LARGE);
            }

            if ($batch && $batchLength + strlen($separator) + strlen($text) > 450) {
                $result = $this->translateBatch($httpClient, $batch, $separator);
                if ($result instanceof JsonResponse) {
                    return $result;
                }
                array_push($translations, ...$result);
                $batch = [];
                $batchLength = 0;
            }

            if ($batch) {
                $batchLength += strlen($separator);
            }
            $batch[] = $text;
            $batchLength += strlen($text);
        }

        if ($batch) {
            $result = $this->translateBatch($httpClient, $batch, $separator);
            if ($result instanceof JsonResponse) {
                return $result;
            }
            array_push($translations, ...$result);
        }

        return $this->json(['translations' => $translations]);
    }

    # Traduis un lot de textes en utilisant l'API MyMemory.
    private function translateBatch(HttpClientInterface $httpClient, array $texts, string $separator): array|JsonResponse
    {
        $response = $httpClient->request('GET', 'https://api.mymemory.translated.net/get', [
            'query' => [
                'q' => implode($separator, $texts),
                'langpair' => 'fr|en',
            ],
        ])->toArray();

        if (!empty($response['quotaFinished'])) {
            return $this->json(['error' => 'Le quota gratuit de traduction est atteint.'], JsonResponse::HTTP_TOO_MANY_REQUESTS);
        }

        if (($response['responseStatus'] ?? null) !== 200) {
            return $this->json(
                ['error' => 'Le service de traduction a rencontré une erreur.'],
                JsonResponse::HTTP_BAD_GATEWAY
            );
        }

        $translatedText = $response['responseData']['translatedText'] ?? '';
        $translations = preg_split('/\s*' . preg_quote($separator, '/') . '\s*/u', $translatedText);
        if ($translations === false || count($translations) !== count($texts)) {
            return $this->json(['error' => 'La réponse du service de traduction est invalide.'], JsonResponse::HTTP_BAD_GATEWAY);
        }

        return $translations;
    }
}

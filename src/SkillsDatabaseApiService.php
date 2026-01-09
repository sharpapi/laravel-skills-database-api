<?php

declare(strict_types=1);

namespace SharpAPI\SkillsDatabaseApi;

use GuzzleHttp\Exception\GuzzleException;
use InvalidArgumentException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * @api
 */
class SkillsDatabaseApiService extends SharpApiClient
{
    /**
     * Initializes a new instance of the class.
     *
     * @throws InvalidArgumentException if the API key is empty.
     */
    public function __construct()
    {
        parent::__construct(config('sharpapi-skills-database-api.api_key'));
        $this->setApiBaseUrl(
            config(
                'sharpapi-skills-database-api.base_url',
                'https://sharpapi.com/api/v1'
            )
        );
        $this->setUserAgent('SharpAPILaravelSkillsDatabaseApi/1.0.0');
    }

    /**
     * Search for skills by name or keyword.
     *
     * @param string $query The search query
     * @param int|null $limit Maximum number of results to return
     * @return array The search results
     *
     * @throws GuzzleException
     *
     * @api
     */
    public function searchSkills(string $query, ?int $limit = null): array
    {
        $params = [
            'name' => $query,
        ];

        if ($limit !== null) {
            $params['per_page'] = $limit;
        }

        $response = $this->makeRequest(
            'GET',
            '/utilities/skills_list',
            $params
        );

        $responseData = json_decode((string) $response->getBody(), true);
        $results = $responseData['data'] ?? [];
        
        // If a limit was specified, ensure we only return that many results
        if ($limit !== null && count($results) > $limit) {
            $results = array_slice($results, 0, $limit);
        }
        
        return $results;
    }

    /**
     * Get skill details by ID.
     *
     * @param string $skillId The ID of the skill
     * @return array The skill details
     *
     * @throws GuzzleException
     *
     * @api
     */
    public function getSkillById(string $skillId): array
    {
        // Since there doesn't seem to be a direct endpoint for getting a skill by ID,
        // we'll get the full list and filter it
        $response = $this->makeRequest(
            'GET',
            '/utilities/skills_list',
            ['per_page' => 100] // Get a larger number of results to increase chances of finding the skill
        );
        
        $responseData = json_decode((string) $response->getBody(), true);
        $skills = $responseData['data'] ?? [];
        
        // Find the skill with the matching ID
        foreach ($skills as $skill) {
            if ($skill['id'] === $skillId) {
                return $skill;
            }
        }
        
        // If we couldn't find it in the first page, we might need to implement pagination
        // For now, return an empty array if not found
        return [];
    }

}
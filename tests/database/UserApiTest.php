<?php

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;

/**
 * @internal
 */
final class UserApiTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';

    private const ADA = [
        'first_name' => 'Ada',
        'last_name'  => 'Lovelace',
        'email'      => 'ada@example.com',
        'gender'     => 'female',
        'telephone'  => '+44 20 7946 0000',
        'age'        => 36,
    ];

    private function addUser(array $overrides = []): int
    {
        return model(UserModel::class)->insert($overrides + self::ADA);
    }

    private function send(string $method, string $path, array $body): TestResponse
    {
        return $this->withBodyFormat('json')->call($method, $path, $body);
    }

    private function json(TestResponse $response): array
    {
        return json_decode($response->getJSON(), true);
    }

    public function testCreatePersistsUser(): void
    {
        $response = $this->send('POST', 'api/users', self::ADA);

        $response->assertStatus(201);
        $user = $this->json($response)['data'];
        $this->assertSame(36, $user['age']);
        $this->assertNotEmpty($user['created_at']);
        $this->seeInDatabase('users', ['id' => $user['id']] + self::ADA);
    }

    public function testCreateReportsEveryMissingRequiredField(): void
    {
        $response = $this->send('POST', 'api/users', ['telephone' => '']);

        $response->assertStatus(422);
        $this->assertSame(
            ['first_name', 'last_name', 'email', 'gender', 'age'],
            array_keys($this->json($response)['messages']),
        );
        $this->seeNumRecords(0, 'users', []);
    }

    /**
     * @dataProvider provideInvalidValues
     */
    public function testCreateRejectsInvalidValue(string $field, mixed $value): void
    {
        $response = $this->send('POST', 'api/users', [$field => $value] + self::ADA);

        $response->assertStatus(422);
        $this->assertSame([$field], array_keys($this->json($response)['messages']));
    }

    public static function provideInvalidValues(): iterable
    {
        yield 'email format' => ['email', 'not-an-email'];
        yield 'email type' => ['email', ['a@example.com']];
        yield 'blank name' => ['first_name', '   '];
        yield 'unknown gender' => ['gender', 'robot'];
        yield 'age zero' => ['age', 0];
        yield 'age too high' => ['age', 121];
        yield 'age not a number' => ['age', 'abc'];
        yield 'telephone letters' => ['telephone', 'call me'];
    }

    public function testDuplicateEmailIsRejected(): void
    {
        $this->addUser();

        $response = $this->send('POST', 'api/users', ['email' => 'ADA@example.com'] + self::ADA);

        $response->assertStatus(422);
        $this->assertArrayHasKey('email', $this->json($response)['messages']);
        $this->seeNumRecords(1, 'users', []);
    }

    public function testMalformedJsonIsRejected(): void
    {
        $this->withBody('{"first_name":')->call('POST', 'api/users')->assertStatus(400);
    }

    public function testShow(): void
    {
        $id = $this->addUser();

        $response = $this->call('GET', "api/users/{$id}");

        $response->assertStatus(200);
        $this->assertSame('ada@example.com', $this->json($response)['data']['email']);
    }

    public function testListSearchesSortsAndPaginates(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->addUser(['email' => "ada{$i}@example.com"]);
        }
        $this->addUser(['first_name' => 'Alan', 'last_name' => 'Turing', 'email' => 'alan@example.com', 'age' => 20]);

        $page = $this->json($this->call('GET', 'api/users', ['q' => 'ada love', 'page' => 2, 'per_page' => 5]));
        $this->assertCount(5, $page['data']);
        $this->assertSame(['page' => 2, 'per_page' => 5, 'total' => 12, 'last_page' => 3], $page['meta']);

        $beyond = $this->json($this->call('GET', 'api/users', ['q' => 'turing', 'page' => 99]));
        $this->assertSame('alan@example.com', $beyond['data'][0]['email']);
        $this->assertSame(1, $beyond['meta']['page']);

        foreach (['last_name' => 'ada12', '-age' => 'ada12', 'age' => 'alan', 'unknown' => 'alan'] as $sort => $first) {
            $sorted = $this->json($this->call('GET', 'api/users', ['sort' => $sort]));
            $this->assertSame("{$first}@example.com", $sorted['data'][0]['email'], "sort={$sort}");
        }
    }

    public function testPutReplacesUserAndKeepsOwnEmail(): void
    {
        $id   = $this->addUser();
        $body = ['age' => 37] + self::ADA;
        unset($body['telephone']);

        $this->send('PUT', "api/users/{$id}", $body)->assertStatus(200);

        $this->seeInDatabase('users', ['id' => $id, 'age' => 37, 'telephone' => null]);
    }

    public function testPutRequiresAllFieldsButPatchDoesNot(): void
    {
        $id = $this->addUser();

        $this->send('PUT', "api/users/{$id}", ['age' => 40])->assertStatus(422);
        $this->send('PATCH', "api/users/{$id}", ['age' => 40])->assertStatus(200);

        $this->seeInDatabase('users', ['id' => $id, 'age' => 40] + self::ADA);
    }

    public function testUpdateRejectsAnotherUsersEmail(): void
    {
        $this->addUser();
        $id = $this->addUser(['email' => 'grace@example.com']);

        $this->send('PUT', "api/users/{$id}", self::ADA)->assertStatus(422);

        $this->seeInDatabase('users', ['id' => $id, 'email' => 'grace@example.com']);
    }

    public function testDelete(): void
    {
        $id = $this->addUser();

        $this->call('DELETE', "api/users/{$id}")->assertStatus(204);

        $this->dontSeeInDatabase('users', ['id' => $id]);
    }

    public function testUnknownUserReturns404(): void
    {
        $this->call('GET', 'api/users/999')->assertStatus(404);
        $this->send('PUT', 'api/users/999', self::ADA)->assertStatus(404);
        $this->call('DELETE', 'api/users/999')->assertStatus(404);
    }

    public function testDashboardUserStatistics(): void
    {
        $this->addUser();
        $this->addUser(['email' => 'alan@example.com', 'gender' => 'male', 'age' => 41]);

        $stats = $this->json($this->call('GET', 'api/dashboard/users'))['data'];

        $this->assertEquals(
            ['total' => 2, 'new_this_month' => 2, 'average_age' => 38.5, 'by_gender' => ['female' => 1, 'male' => 1]],
            $stats,
        );
    }
}

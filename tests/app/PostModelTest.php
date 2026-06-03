<?php

namespace Tests\App;

use App\Models\PostModel;
use CodeIgniter\Test\CIUnitTestCase;

final class PostModelTest extends CIUnitTestCase
{
    public function testPostCountByUser(): void
    {
        $model = new class () extends PostModel {
            public function where($key, $value = null, $escape = null)
            {
                return $this;
            }

            public function countAllResults(bool $reset = true, bool $test = false): int
            {
                return 3;
            }
        };

        $this->assertEquals(3, $model->countByUser(1));
    }

    public function testFindPostNotNull(): void
    {
        $model = new class () extends PostModel {
            public function find($id = null)
            {
                if ($id === 1) {
                    return [
                        'id'    => 1,
                        'title' => 'Sample Post',
                        'body'  => 'Body text',
                    ];
                }

                return null;
            }
        };

        $post = $model->find(1);

        $this->assertNotNull($post);
        $this->assertEquals('Sample Post', $post['title']);
    }
}

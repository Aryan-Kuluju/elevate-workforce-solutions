<?php
require_once __DIR__ . '/Database.php';

/**
 * Category Model
 */
class Category
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Create new category
     */
    public function create(array $data)
    {
        if (!isset($data['slug']) && isset($data['name'])) {
            $data['slug'] = createSlug($data['name']);
        }

        return $this->db->insert('categories', $data);
    }

    /**
     * Find category by ID
     */
    public function findById(int $id)
    {
        $sql = "SELECT * FROM categories WHERE id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Find category by slug
     */
    public function findBySlug(string $slug)
    {
        $sql = "SELECT * FROM categories WHERE slug = :slug";
        return $this->db->fetchOne($sql, ['slug' => $slug]);
    }

    /**
     * Update category
     */
    public function update(int $id, array $data)
    {
        if (isset($data['name']) && !isset($data['slug'])) {
            $data['slug'] = createSlug($data['name']);
        }

        return $this->db->update(
            'categories',
            $data,
            'id = :id',
            ['id' => $id]
        );
    }

    /**
     * Delete category
     */
    public function delete(int $id)
    {
        return $this->db->delete(
            'categories',
            'id = :id',
            ['id' => $id]
        );
    }

    /**
     * Get all categories (with job count)
     */
    public function getAll(string $status = 'active')
    {
        $sql = "
            SELECT 
                c.*,
                COUNT(j.id) AS job_count
            FROM categories c
            LEFT JOIN jobs j 
                ON c.id = j.category_id 
                AND j.status = 'active'
            WHERE c.status = :status
            GROUP BY c.id
            ORDER BY c.name ASC
        ";

        return $this->db->fetchAll($sql, ['status' => $status]);
    }

    /**
     * Get active categories
     */
    public function getActive()
    {
        return $this->getAll('active');
    }

    /**
     * Count categories
     */
    public function count(?string $status = null)
    {
        if ($status !== null) {
            return $this->db->count(
                'categories',
                'status = :status',
                ['status' => $status]
            );
        }

        return $this->db->count('categories');
    }
}

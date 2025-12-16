<?php
require_once __DIR__ . '/Database.php';

/**
 * Job Model
 */
class Job
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Create new job
     */
    public function create(array $data)
    {
        if (!isset($data['slug']) && isset($data['title'])) {
            $data['slug'] = createSlug($data['title']) . '-' . uniqid();
        }

        return $this->db->insert('jobs', $data);
    }

    /**
     * Find job by ID
     */
    public function findById(int $id)
    {
        $sql = "
            SELECT 
                j.*,
                c.company_name,
                c.company_logo,
                c.city AS company_city,
                cat.name AS category_name
            FROM jobs j
            JOIN companies c ON j.company_id = c.id
            JOIN categories cat ON j.category_id = cat.id
            WHERE j.id = :id
        ";

        return $this->db->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Find job by slug
     */
    public function findBySlug(string $slug)
    {
        $sql = "
            SELECT 
                j.*,
                c.company_name,
                c.company_logo,
                c.company_description,
                cat.name AS category_name
            FROM jobs j
            JOIN companies c ON j.company_id = c.id
            JOIN categories cat ON j.category_id = cat.id
            WHERE j.slug = :slug
        ";

        return $this->db->fetchOne($sql, ['slug' => $slug]);
    }

    /**
     * Update job
     */
    public function update(int $id, array $data)
    {
        if (isset($data['title']) && !isset($data['slug'])) {
            $data['slug'] = createSlug($data['title']) . '-' . uniqid();
        }

        return $this->db->update(
            'jobs',
            $data,
            'id = :id',
            ['id' => $id]
        );
    }

    /**
     * Delete job
     */
    public function delete(int $id)
    {
        return $this->db->delete(
            'jobs',
            'id = :id',
            ['id' => $id]
        );
    }

    /**
     * Get all jobs with filters
     */
    public function getAll(array $filters = [])
    {
        $sql = "
            SELECT 
                j.*,
                c.company_name,
                c.company_logo,
                cat.name AS category_name
            FROM jobs j
            JOIN companies c ON j.company_id = c.id
            JOIN categories cat ON j.category_id = cat.id
            WHERE j.status = 'active'
        ";

        $params = [];

        if (!empty($filters['category_id'])) {
            $sql .= " AND j.category_id = :category_id";
            $params['category_id'] = (int)$filters['category_id'];
        }

        if (!empty($filters['job_type'])) {
            $sql .= " AND j.job_type = :job_type";
            $params['job_type'] = $filters['job_type'];
        }

        if (!empty($filters['experience_level'])) {
            $sql .= " AND j.experience_level = :experience_level";
            $params['experience_level'] = $filters['experience_level'];
        }

        if (!empty($filters['location'])) {
            $sql .= " AND (
                j.city LIKE :location
                OR j.state LIKE :location
                OR j.country LIKE :location
            )";
            $params['location'] = '%' . $filters['location'] . '%';
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (
                j.title LIKE :search
                OR j.description LIKE :search
                OR c.company_name LIKE :search
            )";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (array_key_exists('is_remote', $filters)) {
            $sql .= " AND j.is_remote = :is_remote";
            $params['is_remote'] = (int)$filters['is_remote'];
        }

        $sql .= " ORDER BY j.created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get jobs by company
     */
    public function getByCompany(int $companyId, ?string $status = null)
    {
        $sql = "
            SELECT 
                j.*,
                cat.name AS category_name
            FROM jobs j
            JOIN categories cat ON j.category_id = cat.id
            WHERE j.company_id = :company_id
        ";

        $params = ['company_id' => $companyId];

        if ($status !== null) {
            $sql .= " AND j.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY j.created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Increment view count
     */
    public function incrementViews(int $id)
    {
        $sql = "UPDATE jobs SET views = views + 1 WHERE id = :id";
        return $this->db->query($sql, ['id' => $id]);
    }

    /**
     * Get recent jobs
     */
    public function getRecent(int $limit = 10)
    {
        $sql = "
            SELECT 
                j.*,
                c.company_name,
                c.company_logo,
                cat.name AS category_name
            FROM jobs j
            JOIN companies c ON j.company_id = c.id
            JOIN categories cat ON j.category_id = cat.id
            WHERE j.status = 'active'
            ORDER BY j.created_at DESC
            LIMIT :limit
        ";

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Count jobs
     */
    public function count(array $filters = [])
    {
        $sql = "SELECT COUNT(*) AS count FROM jobs WHERE status = 'active'";
        $params = [];

        if (!empty($filters['company_id'])) {
            $sql .= " AND company_id = :company_id";
            $params['company_id'] = (int)$filters['company_id'];
        }

        $result = $this->db->fetchOne($sql, $params);

        return $result ? (int)$result['count'] : 0;
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['first_name', 'last_name', 'email', 'gender', 'telephone', 'age'];
    protected $useTimestamps = true;

    protected array $casts = [
        'id'  => 'int',
        // Casting runs before validation, so null must get through for "required" to report it.
        'age' => '?int',
    ];

    protected $validationRules = [
        // Needed so {id} can be used as a placeholder in the email rule.
        'id'         => 'permit_empty|is_natural_no_zero',
        'first_name' => 'required|string|max_length[100]',
        'last_name'  => 'required|string|max_length[100]',
        'email'      => 'required|string|max_length[254]|valid_email|is_unique[users.email,id,{id}]',
        'gender'     => 'required|string|in_list[male,female,other]',
        'telephone'  => 'permit_empty|string|regex_match[/^\+?[0-9 ()\-]{7,20}$/]|max_length[20]',
        'age'        => 'required|is_natural_no_zero|less_than_equal_to[120]',
    ];

    protected $validationMessages = [
        'email' => [
            'valid_email' => 'Please provide a valid email address.',
            'is_unique'   => 'This email is already in use.',
        ],
        'telephone' => [
            'regex_match' => 'Use 7 to 20 digits, spaces, dashes or parentheses.',
        ],
    ];

    /**
     * Every word of the search must match a name, the email or the telephone.
     */
    public function search(string $query): static
    {
        foreach (preg_split('/\s+/', $query, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            // shortcut: LIKE '%word%' scans the whole table, move to a FULLTEXT index for large tables
            $this->groupStart()
                ->like('first_name', $word)
                ->orLike('last_name', $word)
                ->orLike('email', $word)
                ->orLike('telephone', $word)
                ->groupEnd();
        }

        return $this;
    }

    /**
     * Sorts by last name or age, descending with a leading "-". Anything else means newest first.
     */
    public function sort(string $sort): static
    {
        $columns   = ['last_name' => ['last_name', 'first_name'], 'age' => ['age']];
        $direction = str_starts_with($sort, '-') ? 'DESC' : 'ASC';

        foreach ($columns[ltrim($sort, '-')] ?? [] as $column) {
            $this->orderBy($column, $direction);
        }

        // Equal values need a fixed order, or users could repeat or go missing between pages.
        return $this->orderBy('id', 'DESC');
    }
}

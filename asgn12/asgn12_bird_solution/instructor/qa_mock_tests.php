<?php
// CLI smoke tests for our Active Record and navigation without MySQL/Composer.
// Run from the project root: php instructor/qa_mock_tests.php
// These are NOT a replacement for running the site with real MySQL.

declare(strict_types=1);

final class TestPDO extends PDO
{
    public array $rows = [];
    public int $nextId = 3;
    public int $lastId = 0;

    public function __construct() {}

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        return new TestStatement($this, $query);
    }

    public function query(string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs): PDOStatement|false
    {
        $stmt = new TestStatement($this, $query);
        $stmt->execute();
        return $stmt;
    }

    public function lastInsertId(?string $name = null): string|false
    {
        return (string) $this->lastId;
    }
}

final class TestStatement extends PDOStatement
{
    private array $bound = [];
    private array $results = [];
    private int $affected = 0;

    public function __construct(private TestPDO $db, private string $sql) {}

    public function bindValue(string|int $param, mixed $value, int $type = PDO::PARAM_STR): bool
    {
        $this->bound[$param] = $value;
        return true;
    }

    public function execute(?array $params = null): bool
    {
        $params = $params ?? $this->bound;
        $this->results = [];
        $this->affected = 0;
        $q = trim($this->sql);

        if (str_starts_with($q, 'SELECT')) {
            $rows = array_values($this->db->rows);
            if (str_contains($q, 'WHERE id = :id')) {
                $rows = array_values(array_filter($rows, fn($r) => $r['id'] === (int) ($params[':id'] ?? 0)));
            } elseif (str_contains($q, 'WHERE username = :username')) {
                $rows = array_values(array_filter($rows, fn($r) =>
                    $r['username'] === ($params[':username'] ?? '') &&
                    (!array_key_exists(':excluded', $params) || $r['id'] !== (int) $params[':excluded'])));
            } elseif (str_contains($q, 'WHERE email = :email')) {
                $rows = array_values(array_filter($rows, fn($r) =>
                    $r['email'] === ($params[':email'] ?? '') &&
                    (!array_key_exists(':excluded', $params) || $r['id'] !== (int) $params[':excluded'])));
            } elseif (str_contains($q, 'ORDER BY')) {
                usort($rows, fn($a, $b) => [$a['last_name'], $a['first_name'], $a['id']]
                    <=> [$b['last_name'], $b['first_name'], $b['id']]);
            }
            $this->results = $rows;
            return true;
        }

        if (str_starts_with($q, 'INSERT INTO members')) {
            $id = $this->db->nextId++;
            $this->db->lastId = $id;
            $this->db->rows[$id] = [
                'id' => $id,
                'first_name' => $params[':first_name'],
                'last_name' => $params[':last_name'],
                'email' => $params[':email'],
                'username' => $params[':username'],
                'password_hash' => $params[':password_hash'],
                'role' => $params[':role'],
            ];
            $this->affected = 1;
            return true;
        }

        if (str_starts_with($q, 'UPDATE members')) {
            $id = (int) $params[':id'];
            if (isset($this->db->rows[$id])) {
                foreach (['first_name', 'last_name', 'email', 'username', 'role'] as $column) {
                    $this->db->rows[$id][$column] = $params[':' . $column];
                }
                $this->affected = 1;
            }
            return true;
        }

        if (str_starts_with($q, 'DELETE FROM members')) {
            $id = (int) ($params[':id'] ?? 0);
            if (isset($this->db->rows[$id])) {
                unset($this->db->rows[$id]);
                $this->affected = 1;
            }
            return true;
        }
        throw new RuntimeException('Unexpected SQL in fake test: ' . $this->sql);
    }

    public function fetch(int $mode = PDO::FETCH_DEFAULT, int $cursorOrientation = PDO::FETCH_ORI_NEXT,
        int $cursorOffset = 0): mixed
    {
        return array_shift($this->results) ?? false;
    }

    public function rowCount(): int
    {
        return $this->affected;
    }
}

require dirname(__DIR__) . '/private/classes/Member.php';
require dirname(__DIR__) . '/private/functions.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
    print 'PASS: ' . $message . "\n";
}

function menu(): string
{
    ob_start();
    require dirname(__DIR__) . '/public/nav.php';
    return (string) ob_get_clean();
}

function admin_menu(): string
{
    $admin_nav = true;
    ob_start();
    require dirname(__DIR__) . '/public/nav.php';
    return (string) ob_get_clean();
}

$db = new TestPDO();
$db->rows = [
    1 => ['id'=>1, 'first_name'=>'Charlie', 'last_name'=>'Member', 'username'=>'charlie_demo',
        'email'=>'charlie@example.test', 'password_hash'=>password_hash('correct_horse', PASSWORD_DEFAULT), 'role'=>'member'],
    2 => ['id'=>2, 'first_name'=>'Taylor', 'last_name'=>'Admin', 'username'=>'taylor_admin',
        'email'=>'taylor@example.test', 'password_hash'=>password_hash('correct_horse', PASSWORD_DEFAULT), 'role'=>'admin'],
];
Member::set_database($db);
$_SESSION = [];

check(!is_logged_in() && !is_member() && !is_admin(), 'Visitor has no permissions');
$visitor = menu();
check(str_contains($visitor, '>Login</a>') && str_contains($visitor, '>Register</a>'), 'Visitor sees Login and Register');
check(!str_contains($visitor, '>Logout</a>') && !str_contains($visitor, '>Manage Members</a>'), 'Visitor menu hides Logout and Admin');

$_SESSION['member_id'] = 1;
check(is_logged_in() && is_member() && !is_admin(), 'Member is allowed birds but not Admin');
$memberMenu = menu();
check(str_contains($memberMenu, '>Logout</a>, Charlie'), 'Member menu displays Logout, Charlie');
check(str_contains($memberMenu, '>Create Bird</a>'), 'Member sees Create Bird');
check(!str_contains($memberMenu, '>Login</a>') && !str_contains($memberMenu, '>Register</a>'), 'Member menu hides Login and Register');
check(!str_contains($memberMenu, '>Manage Members</a>') && !str_contains($memberMenu, 'charlie_demo'), 'Member sees neither Admin link nor username as greeting');

$_SESSION['member_id'] = 2;
check(is_admin() && is_member(), 'Admin can also maintain birds');
$admin = menu();
check(str_contains($admin, '>Logout</a>, Taylor') && str_contains($admin, '>Manage Members</a>'), 'Admin sees personalized greeting and Admin link');
check(!str_contains($admin, '>Login</a>') && !str_contains($admin, '>Register</a>'), 'Admin hides Login and Register');
$nested = admin_menu();
check(str_contains($nested, 'href="../logout.php"') && str_contains($nested, 'href="../admin/index.php"'), 'Nested Admin page navigation has correct relative links');

$db->rows[2]['first_name'] = '<script>alert(1)</script>';
$escaped = menu();
check(str_contains($escaped, '&lt;script&gt;alert(1)&lt;/script&gt;') && !str_contains($escaped, '</a>, <script>'), 'First name is escaped for HTML');
$db->rows[2]['first_name'] = 'Taylor';

check(count(Member::find_all()) === 2 && Member::find_by_id(1)?->username === 'charlie_demo', 'Member find_all and find_by_id');
check(Member::find_by_username('taylor_admin')?->role === 'admin', 'Member lookup by username');
check(Member::username_exists('taylor_admin') && !Member::username_exists('taylor_admin', 2), 'Username duplicate check excludes current ID');
check(Member::email_exists('taylor@example.test') && !Member::email_exists('taylor@example.test', 2), 'Email duplicate check excludes current ID');

$public = new Member();
$public->first_name='Guest'; $public->last_name='Signup';
$public->username='new_signup'; $public->email='new_signup@example.test';
$public->role='admin'; // Forged public form value
$public->set_password('example_password_123');
check($public->create() && $public->role === 'member' && $db->rows[$public->id]['role'] === 'member', 'Public signup forces the role to member');
check(password_verify('example_password_123', $db->rows[$public->id]['password_hash']), 'Public signup stores a verifiable password hash');

$createdAdmin = new Member();
$createdAdmin->first_name='New'; $createdAdmin->last_name='Admin';
$createdAdmin->username='new_admin'; $createdAdmin->email='new_admin@example.test';
$createdAdmin->role='admin'; $createdAdmin->set_password('example_password_456');
check($createdAdmin->create_by_admin() && $db->rows[$createdAdmin->id]['role'] === 'admin', 'Admin creation allows admin role');

$invalid = new Member(); $invalid->role='superuser'; $invalid->set_password('secure_password');
try {
    $invalid->create_by_admin();
    check(false, 'Invalid roles must not be saved');
} catch (InvalidArgumentException) {
    check(true, 'Admin creation rejects roles outside allowlist');
}

$oldHash = $db->rows[1]['password_hash'];
$updated = Member::find_by_id(1); $updated->first_name = 'Charles';
check($updated->update_by_admin(2) && $db->rows[1]['first_name'] === 'Charles', 'Admin can update another member');
check($db->rows[1]['password_hash'] === $oldHash, 'Profile updates preserve stored password hash');
$_SESSION['member_id'] = 1;
check(str_contains(menu(), '>Logout</a>, Charles'), 'Changed first name is displayed on next request');

$self = Member::find_by_id(2); $self->role='member';
try {
    $self->update_by_admin(2);
    check(false, 'Admin cannot demote own account');
} catch (DomainException) {
    check(true, 'Admin self-demotion rejected');
}
try {
    Member::find_by_id(2)->delete_by_admin(2);
    check(false, 'Admin cannot delete own account');
} catch (DomainException) {
    check(true, 'Admin self-delete rejected');
}

check(Member::find_by_id((int)$public->id)->delete_by_admin(2), 'Admin can delete a different account');
check(Member::find_by_id((int)$public->id) === null, 'Deleted member no longer exists');
$db->rows[1]['role'] = 'admin';
check(is_admin(), 'Role change in database is reflected in active session');
unset($db->rows[1]);
check(!is_logged_in() && str_contains(menu(), '>Register</a>'), 'Deleted session account becomes visitor on next request');

// Inspect direct URL guards without invoking exit() from require_admin().
$protected = ['index.php','members.php','member.php','new_member.php','edit_member.php','delete_member.php'];
foreach ($protected as $file) {
    $source = file_get_contents(dirname(__DIR__) . '/public/admin/' . $file);
    check(str_contains($source, 'require_admin();'), "Admin page {$file} has a server-side guard");
}

print "ALL ASSIGNMENT 12 MOCK TESTS PASSED\n";

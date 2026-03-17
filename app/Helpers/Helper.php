<?php
/**
 * General Helper Functions
 */

namespace App\Helpers;

class Helper
{
    public static function formatCurrency(float $amount, string $symbol = '₹'): string
    {
        return $symbol . ' ' . number_format($amount, 2);
    }

    public static function formatDate(string $date, string $format = 'd-m-Y'): string
    {
        return date($format, strtotime($date));
    }

    public static function generateNumber(string $prefix, int $id): string
    {
        return $prefix . str_pad($id, 6, '0', STR_PAD_LEFT);
    }

    public static function generateBarcode(): string
    {
        return '200' . str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
    }

    public static function generateSKU(string $brand, string $category, string $variant = ''): string
    {
        $sku = strtoupper(substr($brand, 0, 3) . '-' . substr($category, 0, 3));
        if ($variant) {
            $sku .= '-' . strtoupper(substr($variant, 0, 6));
        }
        $sku .= '-' . strtoupper(substr(uniqid(), -4));
        return $sku;
    }

    public static function flash(string $key, $value = null)
    {
        if ($value !== null) {
            $_SESSION['flash'][$key] = $value;
            return null;
        }
        $val = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $val;
    }

    public static function redirect(string $url, string $message = '', string $type = 'success'): void
    {
        if ($message) {
            self::flash('message', $message);
            self::flash('message_type', $type);
        }
        header("Location: $url");
        exit;
    }

    public static function jsonResponse(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function sanitize(string $value): string
    {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }

    public static function paginate(int $total, int $perPage = 25, int $currentPage = 1): array
    {
        $totalPages = max(1, ceil($total / $perPage));
        $currentPage = max(1, min($currentPage, $totalPages));
        $offset = ($currentPage - 1) * $perPage;

        return [
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $currentPage,
            'total_pages'  => $totalPages,
            'offset'       => $offset,
            'has_prev'     => $currentPage > 1,
            'has_next'     => $currentPage < $totalPages,
        ];
    }

    public static function isTextileMode(): bool
    {
        $type = Auth::businessType();
        return $type === 'textile' || $type === 'hybrid';
    }

    public static function isMobileMode(): bool
    {
        $type = Auth::businessType();
        return $type === 'mobile' || $type === 'hybrid';
    }

    public static function csrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }
}

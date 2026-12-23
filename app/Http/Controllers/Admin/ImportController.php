<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportController extends Controller
{
    public const FIELDS = [
        'email' => 'Email *',
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'full_name' => 'Full name',
        'phone' => 'Phone',
        'country' => 'Country',
        'price' => 'Price',
        'start_date' => 'Start / order date',
        'expiry_date' => 'Expiry date',
        'status' => 'Order status',
        'm3u_url' => 'M3U URL',
        'epg_url' => 'EPG URL',
        'xtream_host' => 'Xtream host',
        'xtream_username' => 'Xtream username',
        'xtream_password' => 'Xtream password',
    ];

    public function index()
    {
        return view('admin.import.upload');
    }

    public function upload(Request $request)
    {
        $request->validate(['csv' => ['required', 'file', 'mimes:csv,txt,xml', 'max:102400']]);

        $path = $request->file('csv')->store('imports');
        [$headers, $rows] = $this->readImport(Storage::path($path), 5);

        if (! $headers) {
            return back()->withErrors(['csv' => 'Could not read any columns from this file.']);
        }

        return view('admin.import.map', [
            'path' => $path,
            'headers' => $headers,
            'preview' => $rows,
            'total' => count($this->readImport(Storage::path($path))[1]),
            'fields' => self::FIELDS,
            'auto' => $this->autoMap($headers),
            'plans' => Plan::where('type', '!=', 'TRIAL')->orderBy('type')->orderBy('duration_months')->get(),
        ]);
    }

    public function run(Request $request)
    {
        $data = $request->validate([
            'path' => ['required', 'string'],
            'plan_id' => ['required', 'exists:plans,id'],
            'map' => ['required', 'array'],
        ]);
        abort_unless(str_starts_with($data['path'], 'imports/') && Storage::exists($data['path']), 404);

        $plan = Plan::findOrFail($data['plan_id']);
        [$headers, $rows] = $this->readImport(Storage::path($data['path']));
        $map = $data['map'];

        $get = function (array $row, string $field) use ($map, $headers) {
            $col = $map[$field] ?? '';
            if ($col === '') return '';
            $i = array_search($col, $headers, true);
            return $i === false ? '' : trim((string) ($row[$i] ?? ''));
        };

        $imported = $skipped = $failed = 0;

        foreach ($rows as $row) {
            $email = strtolower($get($row, 'email'));
            if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;
                continue;
            }

            try {
                $user = User::where('email', $email)->first();
                if (! $user) {
                    $name = trim($get($row, 'first_name') . ' ' . $get($row, 'last_name')) ?: $get($row, 'full_name') ?: Str::before($email, '@');
                    $user = User::create([
                        'name' => $name,
                        'email' => $email,
                        'password' => Hash::make(Str::random(16)),
                        'phone' => $get($row, 'phone') ?: null,
                        'country' => $get($row, 'country') ?: null,
                        'role' => 'customer',
                    ]);
                }

                $start = $this->date($get($row, 'start_date')) ?: now();
                $expiry = $this->date($get($row, 'expiry_date')) ?: $plan->expiryFrom($start);
                $price = $get($row, 'price');

                Order::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'status' => $this->status($get($row, 'status'), $expiry),
                    'price' => is_numeric($price) ? (float) $price : $plan->price,
                    'start_date' => $start,
                    'expiry_date' => $expiry,
                    'm3u_url' => $get($row, 'm3u_url') ?: null,
                    'epg_url' => $get($row, 'epg_url') ?: null,
                    'xtream_host' => $get($row, 'xtream_host') ?: null,
                    'xtream_username' => $get($row, 'xtream_username') ?: null,
                    'xtream_password' => $get($row, 'xtream_password') ?: null,
                    'imported_from' => $this->isXml($data['path']) ? 'xml' : 'csv',
                ]);
                $imported++;
            } catch (\Throwable $e) {
                report($e);
                $failed++;
            }
        }

        Storage::delete($data['path']);

        return view('admin.import.done', compact('imported', 'skipped', 'failed'));
    }

    private function readCsv(string $file, ?int $limit = null): array
    {
        $headers = [];
        $rows = [];
        if (($h = fopen($file, 'r')) === false) {
            return [[], []];
        }
        $first = fgetcsv($h);
        if ($first) {
            $first[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $first[0]);
            $headers = array_map('trim', $first);
        }
        while (($r = fgetcsv($h)) !== false) {
            if ($r === [null] || $r === []) continue;
            $rows[] = $r;
            if ($limit && count($rows) >= $limit) break;
        }
        fclose($h);
        return [$headers, $rows];
    }

    private function readImport(string $file, ?int $limit = null): array
    {
        return $this->isXml($file) ? $this->readXml($file, $limit) : $this->readCsv($file, $limit);
    }

    private function isXml(string $file): bool
    {
        return strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'xml';
    }

    private function readXml(string $file, ?int $limit = null): array
    {
        $xml = simplexml_load_file($file, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        if (! $xml) {
            return [[], []];
        }

        $items = [];
        foreach ($xml->children() as $child) {
            $items[] = $this->flattenXml($child);
        }
        if (! $items && $xml->count()) {
            $items[] = $this->flattenXml($xml);
        }
        if (! $items) {
            return [[], []];
        }

        $headers = [];
        foreach ($items as $item) {
            foreach (array_keys($item) as $header) {
                if (! in_array($header, $headers, true)) {
                    $headers[] = $header;
                }
            }
        }

        $rows = [];
        foreach ($items as $item) {
            $rows[] = array_map(fn (string $header) => $item[$header] ?? '', $headers);
            if ($limit && count($rows) >= $limit) {
                break;
            }
        }
        return [$headers, $rows];
    }

    private function flattenXml(\SimpleXMLElement $node, string $prefix = ''): array
    {
        $values = [];
        foreach ($node->children() as $child) {
            $key = $prefix ? $prefix . '_' . $child->getName() : $child->getName();
            if ($child->children()->count()) {
                $values += $this->flattenXml($child, $key);
            } else {
                $values[$key] = trim((string) $child);
            }
        }
        if (! $values && trim((string) $node) !== '') {
            $values[$prefix ?: $node->getName()] = trim((string) $node);
        }
        return $values;
    }

    private function autoMap(array $headers): array
    {
        $rules = [
            'email' => ['billing email', 'email'],
            'first_name' => ['billing first name', 'first name', 'firstname'],
            'last_name' => ['billing last name', 'last name', 'lastname'],
            'full_name' => ['name', 'full name', 'customer name'],
            'phone' => ['billing phone', 'phone'],
            'country' => ['billing country', 'country'],
            'price' => ['order total', 'total', 'price'],
            'start_date' => ['order date', 'date', 'start date'],
            'expiry_date' => ['expiry date', 'expiry', 'expires'],
            'status' => ['order status', 'status'],
            'm3u_url' => ['m3u', 'm3u url', 'm3u_url'],
            'epg_url' => ['epg', 'epg url', 'epg_url'],
            'xtream_host' => ['xtream host', 'host', 'server url'],
            'xtream_username' => ['xtream username', 'username'],
            'xtream_password' => ['xtream password', 'password'],
        ];
        $map = [];
        foreach ($rules as $field => $names) {
            foreach ($headers as $h) {
                if (in_array(strtolower(trim($h)), $names, true)) {
                    $map[$field] = $h;
                    break;
                }
            }
        }
        return $map;
    }

    private function date(string $v): ?Carbon
    {
        if ($v === '') return null;
        try {
            return Carbon::parse($v);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function status(string $v, Carbon $expiry): string
    {
        $s = strtolower($v);
        if (str_contains($s, 'cancel') || str_contains($s, 'refund')) return 'cancelled';
        if (str_contains($s, 'suspend') || str_contains($s, 'hold')) return 'suspended';
        return $expiry->isPast() ? 'expired' : 'active';
    }
}

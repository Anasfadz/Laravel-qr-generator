<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Exception;

class QrCodeController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function create(Request $request)
    {
        $qrCode = null;
        if ($request->has('id')) {
            $qrCode = \App\Models\QrCode::where('user_id', auth()->id())
                ->where('id', $request->input('id'))
                ->first();
        }
        return view('qrcode', compact('qrCode'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'url' => 'nullable|string|max:2048',
            'slug' => 'nullable|string|max:100',
            'qr_title' => 'nullable|string|max:255',
            'qr_description' => 'nullable|string|max:1000',
            'size' => 'nullable|integer|min:100|max:1000',
            'margin' => 'nullable|integer|min:0|max:20',
            'color' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'bg_color' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'bg_transparent' => 'nullable|boolean',
            'style' => 'nullable|in:square,dot,round',
            'eye_style' => 'nullable|in:default,square,circle',
            'error_correction' => 'nullable|in:L,M,Q,H',
            'gradient' => 'nullable|boolean',
            'gradient_start' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'gradient_end' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'gradient_type' => 'nullable|in:vertical,horizontal,diagonal,inverse_diagonal,radial',
            'custom_eye' => 'nullable|boolean',
            'eye_outer' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'eye_inner' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
        ]);

        try {
            $url = $request->input('url', 'https://laravel.com');
            if (empty($url)) {
                $url = 'https://laravel.com';
            }

            $slug = $request->input('slug');
            if (empty($slug)) {
                $qrId = $request->input('id');
                if ($qrId) {
                    $existingQr = \App\Models\QrCode::where('user_id', auth()->id())->where('id', $qrId)->first();
                    $slug = $existingQr ? $existingQr->slug : null;
                }
                
                if (empty($slug)) {
                    do {
                        $slug = \Illuminate\Support\Str::random(6);
                    } while (\App\Models\QrCode::where('slug', $slug)->exists());
                }
            } else {
                $slug = \Illuminate\Support\Str::slug($slug);
                $existingQrQuery = \App\Models\QrCode::where('slug', $slug);
                if ($request->filled('id')) {
                    $existingQrQuery->where('id', '!=', $request->input('id'));
                }
                if ($existingQrQuery->exists()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'The custom slug is already taken. Please choose another one.'
                    ], 422);
                }
            }

            $size = (int) $request->input('size', 300);
            $margin = (int) $request->input('margin', 1);
            $style = $request->input('style', 'square');
            $eyeStyle = $request->input('eye_style', 'default');
            $errorCorrection = $request->input('error_correction', 'M');

            // Initialize QrCode generator
            $qr = QrCode::format('svg')
                ->size($size)
                ->margin($margin)
                ->errorCorrection($errorCorrection);

            // Style of blocks
            if ($style === 'dot') {
                $qr->style('dot', 0.6);
            } elseif ($style === 'round') {
                $qr->style('round', 0.7);
            } else {
                $qr->style('square');
            }

            // Eye style
            if ($eyeStyle !== 'default') {
                $qr->eye($eyeStyle);
            }

            // Foreground Color or Gradient
            $colorHex = $request->input('color', '#000000');
            $rgbColor = $this->hexToRgb($colorHex);

            if ($request->boolean('gradient')) {
                $startHex = $request->input('gradient_start', '#000000');
                $endHex = $request->input('gradient_end', '#000000');
                $startRgb = $this->hexToRgb($startHex);
                $endRgb = $this->hexToRgb($endHex);
                $gradientType = $request->input('gradient_type', 'vertical');
                $qr->gradient(
                    $startRgb['r'], $startRgb['g'], $startRgb['b'],
                    $endRgb['r'], $endRgb['g'], $endRgb['b'],
                    $gradientType
                );
            } else {
                $qr->color($rgbColor['r'], $rgbColor['g'], $rgbColor['b']);
            }

            // Background Color (Transparent or Solid)
            if ($request->boolean('bg_transparent')) {
                $qr->backgroundColor(255, 255, 255, 0);
            } else {
                $bgColorHex = $request->input('bg_color', '#ffffff');
                $rgbBg = $this->hexToRgb($bgColorHex);
                $qr->backgroundColor($rgbBg['r'], $rgbBg['g'], $rgbBg['b']);
            }

            // Custom Eye Colors
            if ($request->boolean('custom_eye')) {
                $outerHex = $request->input('eye_outer', '#000000');
                $innerHex = $request->input('eye_inner', '#000000');
                $outerRgb = $this->hexToRgb($outerHex);
                $innerRgb = $this->hexToRgb($innerHex);

                // Set eye color for all three eyes (0, 1, 2)
                for ($i = 0; $i < 3; $i++) {
                    $qr->eyeColor(
                        $i,
                        $innerRgb['r'], $innerRgb['g'], $innerRgb['b'],
                        $outerRgb['r'], $outerRgb['g'], $outerRgb['b']
                    );
                }
            }

            // Generate
            $trackingUrl = url('/s/' . $slug);
            $svgString = $qr->generate($trackingUrl);

            // Save to database if requested
            if ($request->boolean('save_history')) {
                $settings = $request->except(['_token', 'url', 'save_history', 'qr_title', 'qr_description', 'id', 'slug']);
                $qrId = $request->input('id');
                if ($qrId) {
                    \App\Models\QrCode::where('user_id', auth()->id())
                        ->where('id', $qrId)
                        ->update([
                            'title' => $request->input('qr_title', 'Untitled QR') ?: 'Untitled QR',
                            'description' => $request->input('qr_description'),
                            'url' => $url,
                            'slug' => $slug,
                            'svg' => (string) $svgString,
                            'settings' => $settings,
                        ]);
                } else {
                    $newQr = \App\Models\QrCode::create([
                        'user_id' => auth()->id(),
                        'title' => $request->input('qr_title', 'Untitled QR') ?: 'Untitled QR',
                        'description' => $request->input('qr_description'),
                        'url' => $url,
                        'slug' => $slug,
                        'svg' => (string) $svgString,
                        'settings' => $settings,
                    ]);
                    $qrId = $newQr->id;
                }
            }

            return response()->json([
                'success' => true,
                'svg' => (string) $svgString,
                'id' => $qrId ?? null,
                'slug' => $slug,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function getHistory()
    {
        $history = \App\Models\QrCode::where('user_id', auth()->id())
            ->withCount('scans')
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'history' => $history,
        ]);
    }

    public function clearHistory()
    {
        \App\Models\QrCode::where('user_id', auth()->id())->delete();
        return response()->json(['success' => true]);
    }

    public function deleteHistoryItem($id)
    {
        \App\Models\QrCode::where('user_id', auth()->id())->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function getScans($id)
    {
        $qrCode = \App\Models\QrCode::where('user_id', auth()->id())->where('id', $id)->firstOrFail();
        $scans = $qrCode->scans()->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'scans' => $scans,
        ]);
    }

    private function hexToRgb($hex)
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2))
        ];
    }

    public function trackAndRedirect($slug)
    {
        $qrCode = \App\Models\QrCode::where('slug', $slug)->firstOrFail();

        $userAgent = request()->userAgent();
        $parsedAgent = $this->parseUserAgent($userAgent);

        \App\Models\QrScan::create([
            'qr_code_id' => $qrCode->id,
            'ip_address' => request()->ip(),
            'user_agent' => $userAgent,
            'device_type' => $parsedAgent['device_type'],
            'browser' => $parsedAgent['browser'],
            'platform' => $parsedAgent['platform'],
        ]);

        return redirect()->away($qrCode->url);
    }

    private function parseUserAgent($userAgent)
    {
        if (empty($userAgent)) {
            return [
                'device_type' => 'Unknown',
                'browser' => 'Unknown',
                'platform' => 'Unknown',
            ];
        }

        // Determine device type
        $deviceType = 'Desktop';
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $userAgent)) {
            $deviceType = 'Tablet';
        } elseif (preg_match('/(mobi|ipod|phone|blackberry|opera mini|fennec|minimo|symbian|psp|opera mobi)/i', $userAgent)) {
            $deviceType = 'Mobile';
        }

        // Determine platform
        $platform = 'Unknown';
        if (preg_match('/windows|win32/i', $userAgent)) {
            $platform = 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            $platform = 'macOS';
        } elseif (preg_match('/android/i', $userAgent)) {
            $platform = 'Android';
        } elseif (preg_match('/iphone|ipad|ipod/i', $userAgent)) {
            $platform = 'iOS';
        } elseif (preg_match('/linux/i', $userAgent)) {
            $platform = 'Linux';
        }

        // Determine browser
        $browser = 'Unknown';
        if (preg_match('/chrome|crios/i', $userAgent) && !preg_match('/opr|opios|edg|edge/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/safari/i', $userAgent) && !preg_match('/chrome|crios|opr|opios|edg|edge/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/firefox|fxios/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/edg|edge/i', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/opr|opera/i', $userAgent)) {
            $browser = 'Opera';
        }

        return [
            'device_type' => $deviceType,
            'browser' => $browser,
            'platform' => $platform,
        ];
    }
}

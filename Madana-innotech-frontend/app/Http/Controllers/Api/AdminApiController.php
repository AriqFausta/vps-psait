<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;

class AdminApiController extends Controller
{
    protected $backendUrl;
    protected $client;

    public function __construct()
    {
        $this->backendUrl = env('BACKEND_API_URL', 'http://localhost:8001');
        $this->client = new Client(['timeout' => 30.0]);
    }

    // ─── HERO ENDPOINTS ─────────────────────────────────────
    public function getHero()
    {
        $hero = session()->get('hero_data', [
            'title' => 'We Build Digital Experiences',
            'description' => 'Creating innovative web and mobile solutions that drive business growth and user engagement.',
            'tagline' => 'Est. 2015 · Jakarta, Indonesia',
            'stat1' => '10+',
            'stat2' => '200+',
            'stat3' => '98%'
        ]);
        return response()->json($hero);
    }

    public function updateHero(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:60',
            'description' => 'required|string|max:160',
            'tagline' => 'required|string|max:50',
            'stat1' => 'required|string',
            'stat2' => 'required|string',
            'stat3' => 'required|string'
        ]);

        session()->put('hero_data', $validated);
        return response()->json(['message' => 'Hero section updated', 'data' => $validated]);
    }

    // ─── ABOUT ENDPOINTS ────────────────────────────────────
    public function getAbout()
    {
        $about = session()->get('about_data', [
            'companyName' => 'MyCompany',
            'companyTagline' => 'Digital Solutions Agency',
            'aboutDesc' => 'We are a creative agency focused on delivering excellence in every project.',
            'missionDesc' => 'To empower businesses through innovative digital solutions.',
            'visionDesc' => 'To be the leading digital transformation partner in Southeast Asia.'
        ]);
        return response()->json($about);
    }

    public function updateAbout(Request $request)
    {
        try {
            $validated = $request->validate([
                'companyName' => 'required|string|max:100',
                'companyTagline' => 'required|string|max:100',
                'aboutDesc' => 'required|string',
                'missionDesc' => 'required|string',
                'visionDesc' => 'required|string'
            ]);

            $multipart = [];
            
            // Add all fields
            foreach ($validated as $key => $value) {
                $multipart[] = [
                    'name' => $key,
                    'contents' => (string)$value
                ];
            }
            
            // Add image if present
            if ($request->hasFile('about_image')) {
                $file = $request->file('about_image');
                $multipart[] = [
                    'name' => 'about_image',
                    'contents' => \GuzzleHttp\Psr7\Utils::tryFopen($file->getRealPath(), 'r'),
                    'filename' => $file->getClientOriginalName(),
                    'headers' => ['Content-Type' => $file->getMimeType()]
                ];
            }
            
            // For now, use PUT to ID 1 (assuming single about record)
            $response = $this->client->request('PUT', "{$this->backendUrl}/api/about/1", [
                'multipart' => $multipart,
                'headers' => [
                    'Accept' => 'application/json',
                    'X-Requested-With' => 'XMLHttpRequest',
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            return response()->json(['message' => 'About section updated', 'data' => $result['data'] ?? $result]);
        } catch (\Exception $e) {
            // Fallback to session if backend fails (graceful degradation)
            \Log::warning('About proxy to backend failed, using session fallback', ['error' => $e->getMessage()]);
            
            $validated = $request->validate([
                'companyName' => 'required|string|max:100',
                'companyTagline' => 'required|string|max:100',
                'aboutDesc' => 'required|string',
                'missionDesc' => 'required|string',
                'visionDesc' => 'required|string'
            ]);
            
            session()->put('about_data', $validated);
            return response()->json(['message' => 'About section updated (session)', 'data' => $validated]);
        }
    }

    // ─── PORTFOLIO ENDPOINTS (PROXY TO BACKEND) ─────────────
    public function getPortfolio()
    {
        try {
            $response = $this->client->get("{$this->backendUrl}/api/portfolio", [
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);
            $data = json_decode($response->getBody()->getContents(), true);
            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('Failed to get portfolio from backend', ['error' => $e->getMessage()]);
            return response()->json(session()->get('portfolio_data', []));
        }
    }

    public function createPortfolio(Request $request)
    {
        try {
            // Minimal validation - accept all fields
            $request->validate([
                'title' => 'required|string',
                'category' => 'required|string',
                'description' => 'required|string'
            ]);

            $multipart = [];
            
            // Add all fields from request except file
            foreach ($request->except('portfolio_image') as $key => $value) {
                if (is_array($value)) {
                    // Handle arrays (like deliverables)
                    $multipart[] = [
                        'name' => $key,
                        'contents' => json_encode($value)
                    ];
                } else {
                    $multipart[] = [
                        'name' => $key,
                        'contents' => (string)$value
                    ];
                }
            }

            // Add file if present
            if ($request->hasFile('portfolio_image')) {
                $file = $request->file('portfolio_image');
                $multipart[] = [
                    'name' => 'portfolio_image',
                    'contents' => \GuzzleHttp\Psr7\Utils::tryFopen($file->getRealPath(), 'r'),
                    'filename' => $file->getClientOriginalName(),
                    'headers' => ['Content-Type' => $file->getMimeType()]
                ];
            }

            // POST to backend - use proper HTTP method
            $response = $this->client->request('POST', "{$this->backendUrl}/api/portfolio", [
                'multipart' => $multipart,
                'headers' => [
                    'Accept' => 'application/json',
                    'X-Requested-With' => 'XMLHttpRequest',
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            return response()->json(['message' => 'Portfolio item created', 'data' => $result['data'] ?? $result], 201);
        } catch (\Exception $e) {
            \Log::error('Portfolio create proxy error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'url' => "{$this->backendUrl}/api/portfolio"
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updatePortfolio(Request $request, $id)
    {
        try {
            $multipart = [];
            
            // Add all form fields except portfolio_image
            foreach ($request->except('portfolio_image') as $key => $value) {
                if (is_array($value)) {
                    // Handle arrays (like deliverables) - convert to JSON
                    $multipart[] = [
                        'name' => $key,
                        'contents' => json_encode($value)
                    ];
                } else {
                    $multipart[] = [
                        'name' => $key,
                        'contents' => (string)$value
                    ];
                }
            }
            
            // Add file if present - use Guzzle stream for proper file handling
            if ($request->hasFile('portfolio_image')) {
                $file = $request->file('portfolio_image');
                $multipart[] = [
                    'name' => 'portfolio_image',
                    'contents' => \GuzzleHttp\Psr7\Utils::tryFopen($file->getRealPath(), 'r'),
                    'filename' => $file->getClientOriginalName(),
                    'headers' => ['Content-Type' => $file->getMimeType()]
                ];
            }
            
            // Use PUT method directly (not POST with _method spoofing)
            // Guzzle will handle multipart correctly with actual PUT HTTP verb
            $response = $this->client->request('PUT', "{$this->backendUrl}/api/portfolio/{$id}", [
                'multipart' => $multipart,
                'headers' => [
                    'Accept' => 'application/json',
                    'X-Requested-With' => 'XMLHttpRequest',
                ]
            ]);
            
            $result = json_decode($response->getBody()->getContents(), true);
            return response()->json(['message' => 'Portfolio item updated', 'data' => $result['data'] ?? $result]);
        } catch (\Exception $e) {
            \Log::error('Portfolio update proxy error', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'url' => "{$this->backendUrl}/api/portfolio/{$id}",
                'request_keys' => array_keys($request->except('portfolio_image'))
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deletePortfolio($id)
    {
        try {
            $response = $this->client->request('DELETE', "{$this->backendUrl}/api/portfolio/{$id}", [
                'headers' => [
                    'Accept' => 'application/json',
                    'X-Requested-With' => 'XMLHttpRequest',
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            return response()->json(['message' => 'Portfolio item deleted', 'data' => $result['data'] ?? null]);
        } catch (\Exception $e) {
            \Log::error('Portfolio delete proxy error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ─── SKILLS ENDPOINTS ───────────────────────────────────
    public function getSkills()
    {
        $skills = session()->get('skills_data', [
            ['id' => 1, 'name' => 'Strategy'],
            ['id' => 2, 'name' => 'Design'],
            ['id' => 3, 'name' => 'Development'],
            ['id' => 4, 'name' => 'Marketing'],
            ['id' => 5, 'name' => 'Consulting']
        ]);
        return response()->json($skills);
    }

    public function createSkill(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50'
        ]);

        $skills = session()->get('skills_data', []);
        $id = count($skills) > 0 ? max(array_column($skills, 'id')) + 1 : 1;
        $skill = array_merge(['id' => $id], $validated);
        $skills[] = $skill;
        session()->put('skills_data', $skills);

        return response()->json(['message' => 'Skill created', 'data' => $skill], 201);
    }

    public function updateSkill(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50'
        ]);

        $skills = session()->get('skills_data', []);
        foreach ($skills as &$skill) {
            if ($skill['id'] == $id) {
                $skill = array_merge($skill, $validated);
                break;
            }
        }
        session()->put('skills_data', $skills);

        return response()->json(['message' => 'Skill updated', 'data' => $validated]);
    }

    public function deleteSkill($id)
    {
        $skills = session()->get('skills_data', []);
        $skills = array_filter($skills, fn($s) => $s['id'] != $id);
        session()->put('skills_data', array_values($skills));

        return response()->json(['message' => 'Skill deleted']);
    }

    // ─── SERVICES ENDPOINTS ─────────────────────────────────
    public function getServices()
    {
        $services = session()->get('services_data', [
            ['id' => 1, 'title' => 'Web Development', 'description' => 'Custom web applications built with modern frameworks'],
            ['id' => 2, 'title' => 'Mobile App Development', 'description' => 'Native and cross-platform mobile solutions'],
            ['id' => 3, 'title' => 'UI/UX Design', 'description' => 'Beautiful and functional user interface designs'],
            ['id' => 4, 'title' => 'Digital Marketing', 'description' => 'Strategic marketing solutions for digital growth'],
            ['id' => 5, 'title' => 'Cloud Solutions', 'description' => 'Scalable cloud infrastructure and management'],
            ['id' => 6, 'title' => 'Consulting', 'description' => 'Technology strategy and business consulting'],
        ]);
        return response()->json($services);
    }

    public function createService(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'required|string|max:200'
        ]);

        $services = session()->get('services_data', []);
        $id = count($services) > 0 ? max(array_column($services, 'id')) + 1 : 1;
        $service = array_merge(['id' => $id], $validated);
        $services[] = $service;
        session()->put('services_data', $services);

        return response()->json(['message' => 'Service created', 'data' => $service], 201);
    }

    public function updateService(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'required|string|max:200'
        ]);

        $services = session()->get('services_data', []);
        foreach ($services as &$service) {
            if ($service['id'] == $id) {
                $service = array_merge($service, $validated);
                break;
            }
        }
        session()->put('services_data', $services);

        return response()->json(['message' => 'Service updated', 'data' => $validated]);
    }

    public function deleteService($id)
    {
        $services = session()->get('services_data', []);
        $services = array_filter($services, fn($s) => $s['id'] != $id);
        session()->put('services_data', array_values($services));

        return response()->json(['message' => 'Service deleted']);
    }

    // ─── TECHNOLOGIES ENDPOINTS ─────────────────────────────
    public function getTechnologies()
    {
        $tech = session()->get('technologies_data', [
            ['id' => 1, 'name' => 'React', 'category' => 'Frontend'],
            ['id' => 2, 'name' => 'Laravel', 'category' => 'Backend'],
            ['id' => 3, 'name' => 'Node.js', 'category' => 'Backend'],
            ['id' => 4, 'name' => 'Vue.js', 'category' => 'Frontend'],
            ['id' => 5, 'name' => 'PostgreSQL', 'category' => 'Database'],
            ['id' => 6, 'name' => 'Docker', 'category' => 'DevOps'],
        ]);
        return response()->json($tech);
    }

    public function createTechnology(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'category' => 'required|string|max:50'
        ]);

        $tech = session()->get('technologies_data', []);
        $id = count($tech) > 0 ? max(array_column($tech, 'id')) + 1 : 1;
        $technology = array_merge(['id' => $id], $validated);
        $tech[] = $technology;
        session()->put('technologies_data', $tech);

        return response()->json(['message' => 'Technology created', 'data' => $technology], 201);
    }

    public function updateTechnology(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'category' => 'required|string|max:50'
        ]);

        $tech = session()->get('technologies_data', []);
        foreach ($tech as &$technology) {
            if ($technology['id'] == $id) {
                $technology = array_merge($technology, $validated);
                break;
            }
        }
        session()->put('technologies_data', $tech);

        return response()->json(['message' => 'Technology updated', 'data' => $validated]);
    }

    public function deleteTechnology($id)
    {
        $tech = session()->get('technologies_data', []);
        $tech = array_filter($tech, fn($t) => $t['id'] != $id);
        session()->put('technologies_data', array_values($tech));

        return response()->json(['message' => 'Technology deleted']);
    }

    // ─── CONTACT INFO ENDPOINTS ─────────────────────────────
    public function getContactInfo()
    {
        try {
            $response = $this->client->get("{$this->backendUrl}/api/contact-info", [
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);
            $data = json_decode($response->getBody()->getContents(), true);
            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('Failed to get contact info from backend', ['error' => $e->getMessage()]);
            return response()->json(session()->get('contact_info_data', [
                'phone' => '+62 812 3456 7890',
                'email' => 'hello@example.com',
                'address' => 'Jl. Sudirman No. 1',
                'city' => 'Jakarta Selatan',
                'office_hours' => 'Mon - Fri: 9AM - 6PM',
                'linkedin' => 'https://linkedin.com/company/mycompany',
                'instagram' => 'https://instagram.com/mycompany',
                'twitter' => 'https://twitter.com/mycompany',
                'facebook' => 'https://facebook.com/mycompany'
            ]));
        }
    }

    public function updateContactInfo(Request $request)
    {
        try {
            $validated = $request->validate([
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:100',
                'address' => 'required|string|max:200',
                'city' => 'required|string|max:100',
                'office_hours' => 'required|string|max:100',
                'linkedin' => 'nullable|url',
                'instagram' => 'nullable|url',
                'twitter' => 'nullable|url',
                'facebook' => 'nullable|url'
            ]);

            $response = $this->client->request('PUT', "{$this->backendUrl}/api/contact-info/1", [
                'json' => $validated,
                'headers' => [
                    'Accept' => 'application/json',
                    'X-Requested-With' => 'XMLHttpRequest',
                ]
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            return response()->json(['message' => 'Contact info updated', 'data' => $result['data'] ?? $result]);
        } catch (\Exception $e) {
            \Log::warning('Contact info proxy to backend failed, using session fallback', ['error' => $e->getMessage()]);
            
            $validated = $request->validate([
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:100',
                'address' => 'required|string|max:200',
                'city' => 'required|string|max:100',
                'office_hours' => 'required|string|max:100',
                'linkedin' => 'nullable|url',
                'instagram' => 'nullable|url',
                'twitter' => 'nullable|url',
                'facebook' => 'nullable|url'
            ]);
            
            session()->put('contact_info_data', $validated);
            return response()->json(['message' => 'Contact info updated (session)', 'data' => $validated]);
        }
    }
}

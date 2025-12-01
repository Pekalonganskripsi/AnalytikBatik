<?php

namespace App\Http\Controllers;

use App\Models\Estimation;
use App\Services\ExpertSystemService;
use App\Services\FuzzyLogicService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EstimationController extends Controller
{
    protected $expertSystemService;
    protected $fuzzyLogicService;

    public function __construct(ExpertSystemService $expertSystemService, FuzzyLogicService $fuzzyLogicService)
    {
        $this->expertSystemService = $expertSystemService;
        $this->fuzzyLogicService = $fuzzyLogicService;
    }

    /**
     * Display the estimation form.
     */
    public function create()
    {
        return view('estimations.create');
    }

    /**
     * Store a newly created estimation in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kain' => 'required|string',
            'ukuran_kain' => 'required|string',
            'kerumitan' => 'required|string|in:sederhana,sedang,rumit',
            'jumlah_warna' => 'required|integer|min:1|max:20',
            'jenis_pewarna' => 'required|string',
            'lama_pengerjaan' => 'required|integer|min:1|max:100',
            'reputasi_pengrajin' => 'required|string',
            'kondisi_pasar' => 'required|string',
        ]);

        // Calculate rule-based price
        $rulePrice = $this->expertSystemService->generateRulePrice($validated);

        // Calculate fuzzy logic result
        $fuzzyResult = $this->fuzzyLogicService->calculate($validated, $rulePrice);

        // Create estimation record
        $estimation = Estimation::create([
            'user_id' => Auth::id(),
            'jenis_kain' => $validated['jenis_kain'],
            'ukuran_kain' => $validated['ukuran_kain'],
            'kerumitan' => $validated['kerumitan'],
            'jumlah_warna' => $validated['jumlah_warna'],
            'jenis_pewarna' => $validated['jenis_pewarna'],
            'lama_pengerjaan' => $validated['lama_pengerjaan'],
            'reputasi_pengrajin' => $validated['reputasi_pengrajin'],
            'kondisi_pasar' => $validated['kondisi_pasar'],
            'harga_rule' => $rulePrice,
            'kategori_fuzzy' => $fuzzyResult['fuzzy_category'],
            'harga_final' => $fuzzyResult['final_price'],
        ]);

        return redirect()->route('estimations.show', $estimation->id)->with('success', 'Estimasi berhasil dibuat!');
    }

    /**
     * Display the specified estimation.
     */
    public function show(Estimation $estimation)
    {
        // Ensure user can only view their own estimations
        if ($estimation->user_id !== Auth::id()) {
            abort(403);
        }

        return view('estimations.show', compact('estimation'));
    }

    /**
     * Display a listing of the user's estimations.
     */
    public function index()
    {
        $estimations = Auth::user()->estimations()->latest()->paginate(10);

        return view('estimations.index', compact('estimations'));
    }

    /**
     * Show the form for editing the specified estimation.
     */
    public function edit(Estimation $estimation)
    {
        // Ensure user can only edit their own estimations
        if ($estimation->user_id !== Auth::id()) {
            abort(403);
        }

        return view('estimations.edit', compact('estimation'));
    }

    /**
     * Update the specified estimation in storage.
     */
    public function update(Request $request, Estimation $estimation)
    {
        // Ensure user can only update their own estimations
        if ($estimation->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'jenis_kain' => 'required|string',
            'ukuran_kain' => 'required|string',
            'kerumitan' => 'required|string|in:sederhana,sedang,rumit',
            'jumlah_warna' => 'required|integer|min:1|max:20',
            'jenis_pewarna' => 'required|string',
            'lama_pengerjaan' => 'required|integer|min:1|max:100',
            'reputasi_pengrajin' => 'required|string',
            'kondisi_pasar' => 'required|string',
        ]);

        // Calculate rule-based price
        $rulePrice = $this->expertSystemService->generateRulePrice($validated);

        // Calculate fuzzy logic result
        $fuzzyResult = $this->fuzzyLogicService->calculate($validated, $rulePrice);

        // Update estimation record
        $estimation->update([
            'jenis_kain' => $validated['jenis_kain'],
            'ukuran_kain' => $validated['ukuran_kain'],
            'kerumitan' => $validated['kerumitan'],
            'jumlah_warna' => $validated['jumlah_warna'],
            'jenis_pewarna' => $validated['jenis_pewarna'],
            'lama_pengerjaan' => $validated['lama_pengerjaan'],
            'reputasi_pengrajin' => $validated['reputasi_pengrajin'],
            'kondisi_pasar' => $validated['kondisi_pasar'],
            'harga_rule' => $rulePrice,
            'kategori_fuzzy' => $fuzzyResult['fuzzy_category'],
            'harga_final' => $fuzzyResult['final_price'],
        ]);

        return redirect()->route('estimations.show', $estimation->id)->with('success', 'Estimasi berhasil diperbarui!');
    }

    /**
     * Remove the specified estimation from storage.
     */
    public function destroy(Estimation $estimation)
    {
        // Ensure user can only delete their own estimations
        if ($estimation->user_id !== Auth::id()) {
            abort(403);
        }

        $estimation->delete();

        return redirect()->route('estimations.index')->with('success', 'Estimasi berhasil dihapus!');
    }
}
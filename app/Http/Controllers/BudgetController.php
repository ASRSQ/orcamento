<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\Client;
use App\Models\Material;
use App\Models\BudgetImage;
use Illuminate\Support\Facades\Log;
use PDF;


class BudgetController extends Controller
{

    public function index()
    {
        $budgets = Budget::with('client')->get();

        return view('budgets.index', compact('budgets'));
    }


    public function create()
    {
        $clients = Client::all();

        return view('budgets.create', compact('clients'));
    }


   public function store(Request $request)
{

    Log::info('INICIO STORE', $request->all());

    $budget = Budget::create([

        'client_id' => $request->client_id,
        'title' => $request->title,
        'description' => $request->description,

        'labor_cost' => $request->labor_cost ?? 0,
        'materials_cost' => 0,
        'total_cost' => 0,

        'status' => $request->status ?? 'draft',

        'budget_date' => $request->budget_date,
        'delivery_date' => $request->delivery_date

    ]);

    Log::info('ORCAMENTO CRIADO', ['budget_id'=>$budget->id]);

    $materialsTotal = 0;

    if($request->materials){

        foreach($request->materials as $material){

            if(empty($material['name'])){
                continue;
            }

            $total = $material['quantity'] * $material['unit_price'];

            Material::create([

                'budget_id' => $budget->id,
                'name' => $material['name'],
                'quantity' => $material['quantity'],
                'unit_price' => $material['unit_price'],
                'total_price' => $total

            ]);

            $materialsTotal += $total;

        }

    }

    $budget->materials_cost = $materialsTotal;
    $budget->total_cost = $materialsTotal + ($request->labor_cost ?? 0);
    $budget->save();

    Log::info('TOTAL CALCULADO', [
        'materials_cost'=>$materialsTotal,
        'total_cost'=>$budget->total_cost
    ]);


    /*
    -----------------------
    DEBUG IMAGENS
    -----------------------
    */

    Log::info('VERIFICANDO IMAGENS');

    if($request->hasFile('images')){

        Log::info('IMAGENS DETECTADAS');

        foreach($request->file('images') as $image){

            Log::info('PROCESSANDO IMAGEM');

            if(!$image->isValid()){

                Log::error('IMAGEM INVALIDA');

                continue;
            }

            $path = $image->store('budgets','public');

            Log::info('IMAGEM SALVA NO STORAGE', ['path'=>$path]);

            $saved = BudgetImage::create([

                'budget_id' => $budget->id,
                'image_path' => $path

            ]);

            Log::info('IMAGEM SALVA NO BD', $saved->toArray());

        }

    }else{

        Log::warning('NENHUMA IMAGEM ENVIADA');

    }

    return redirect()->route('budgets.index');

}


    public function show($id)
    {
        $budget = Budget::with(['client','materials','images'])->findOrFail($id);

        return view('budgets.show', compact('budget'));
    }


    public function edit($id)
    {
        $budget = Budget::with('materials')->findOrFail($id);

        $clients = Client::all();

        return view('budgets.edit', compact('budget','clients'));
    }


    public function update(Request $request, $id)
    {

        $budget = Budget::findOrFail($id);

        $budget->update([

            'client_id' => $request->client_id,
            'title' => $request->title,
            'description' => $request->description,

            'labor_cost' => $request->labor_cost ?? 0,

            'status' => $request->status,

            'budget_date' => $request->budget_date,
            'delivery_date' => $request->delivery_date

        ]);

        return redirect()->route('budgets.show',$budget->id);

    }


    public function destroy($id)
    {
        $budget = Budget::findOrFail($id);

        $budget->delete();

        return redirect()->route('budgets.index');
    }
public function generatePdf($id)
{

    $budget = Budget::with(['client','materials'])->findOrFail($id);

    $pdf = PDF::loadView('budgets.pdf', compact('budget'));

    $filename = 'orcamento_' . $budget->id . '_' . now()->format('Y-m-d_H-i-s') . '.pdf';

    return $pdf->download($filename);

}
public function generatePdfWithImages($id)
{

    $budget = Budget::with(['client','materials','images'])->findOrFail($id);

    $pdf = PDF::loadView('budgets.pdf_images', compact('budget'));

    $filename = 'orcamento_com_imagens_' . $budget->id . '_' . now()->format('Y-m-d_H-i-s') . '.pdf';

    return $pdf->download($filename);

}



}
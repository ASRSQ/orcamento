<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BudgetController;

/*
|--------------------------------------------------------------------------
| Página inicial -> lista de orçamentos
|--------------------------------------------------------------------------
*/

Route::get('/', [BudgetController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Rotas de Orçamentos
|--------------------------------------------------------------------------
*/

Route::get('/budgets', [BudgetController::class, 'index'])->name('budgets.index');

Route::get('/budgets/create', [BudgetController::class, 'create'])->name('budgets.create');

Route::post('/budgets', [BudgetController::class, 'store'])->name('budgets.store');

Route::get('/budgets/{budget}', [BudgetController::class, 'show'])->name('budgets.show');

Route::get('/budgets/{budget}/edit', [BudgetController::class, 'edit'])->name('budgets.edit');

Route::put('/budgets/{budget}', [BudgetController::class, 'update'])->name('budgets.update');

Route::delete('/budgets/{budget}', [BudgetController::class, 'destroy'])->name('budgets.destroy');
Route::get('/budgets/{id}/pdf', [BudgetController::class,'generatePdf'])
->name('budgets.pdf');

Route::get('/budgets/{id}/pdf-images', [BudgetController::class,'generatePdfWithImages'])
->name('budgets.pdfImages');
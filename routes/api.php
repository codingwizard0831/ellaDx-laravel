<?php

use Illuminate\Support\Facades\Route;
use Lightit\Fifty410\Authentication\App\Webapp\Controllers\LoginController;
use Lightit\Fifty410\Authentication\App\Webapp\Controllers\LogoutController;
use Lightit\Fifty410\Authentication\App\Webapp\Controllers\RefreshTokenController;
use Lightit\Fifty410\Authentication\App\Webapp\Controllers\ChangePasswordController;
use Lightit\Fifty410\Authentication\App\Webapp\Controllers\SendPasswordResetLinkController;
use Lightit\Fifty410\Chats\App\Controllers\CreateChatController;
use Lightit\Fifty410\Chats\App\Controllers\CreateChatMessageController;
use Lightit\Fifty410\Chats\App\Controllers\GetChatMessagesController;
use Lightit\Fifty410\Chats\App\Controllers\GetChatsController;
use Lightit\Fifty410\Chats\App\Policies\ChatPolicy;
use Lightit\Fifty410\Labs\App\Controllers\GetRequisitionPDFController;
use Lightit\Fifty410\Labs\App\Controllers\GetResultsPDFController;
use Lightit\Fifty410\Labs\App\Controllers\ListPatientLabsController;
use Lightit\Fifty410\Labs\App\Policies\LabDocumentsPolicy;
use Lightit\Fifty410\IntakeForms\App\Controllers\LabsIntakeFormController;
use Lightit\Fifty410\Patients\App\Controllers\Documents\CreatePatientDocumentController;
use Lightit\Fifty410\Patients\App\Controllers\Documents\DeletePatientDocumentController;
use Lightit\Fifty410\Patients\App\Controllers\Documents\DownloadPatientDocumentController;
use Lightit\Fifty410\Patients\App\Controllers\Documents\ListPatientDocumentsController;
use Lightit\Fifty410\Patients\App\Controllers\Documents\UpdatePatientDocumentController;
use Lightit\Fifty410\Patients\App\Controllers\GetLastPatientPlanController;
use Lightit\Fifty410\Patients\App\Controllers\GetPatientController;
use Lightit\Fifty410\Patients\App\Controllers\ListLicensedStatesController;
use Lightit\Fifty410\Patients\App\Controllers\UpdatePatientController;
use Lightit\Fifty410\Payment\App\Controllers\DownloadPatientSuperbillController;
use Lightit\Fifty410\Payment\App\Controllers\ListPatientSuperbillsController;
use Lightit\Fifty410\Patients\App\Policies\DocumentPolicy;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/licensed-states', ListLicensedStatesController::class)
    ->name('licensed-states');


Route::post('/auth/login', LoginController::class)->name('auth.login');
Route::post('/auth/refresh-token', RefreshTokenController::class)->name('auth.refresh');

Route::middleware('auth:api')
    ->group(static function () {
        Route::post('/auth/logout', LogoutController::class)
            ->name('logout');

        Route::prefix('/patients')
            ->name('patients.')
            ->group(static function () {
                Route::get('/', GetPatientController::class)->name('view');
                Route::put('/', UpdatePatientController::class)->name('update');
            });

        Route::prefix('/chats')
            ->name('chats.')
            ->group(static function () {
                Route::post('/', CreateChatController::class)->name('store');
                Route::get('/', GetChatsController::class)->name('show');
                Route::prefix('{chatId}/messages')
                    ->name('messages.')
                    ->group(static function () {
                        Route::get('/', GetChatMessagesController::class)->name('show')
                            ->can(ChatPolicy::VIEW, 'chatId');
                        Route::post('/', CreateChatMessageController::class)->name('store')
                            ->can(ChatPolicy::SEND_MESSAGE, 'chatId');
                    });
            });

        Route::prefix('/superbills')
            ->name('superbills.')
            ->group(static function () {
                Route::get('/history', ListPatientSuperbillsController::class)->name('index');
                Route::get('/{superbill}/download', DownloadPatientSuperbillController::class)->name('download');
            });

        Route::prefix('documents')
            ->name('documents.')
            ->group(static function () {
                Route::get('/', ListPatientDocumentsController::class)->name('index');
                Route::post('/upload', CreatePatientDocumentController::class)->name('store');
                Route::put('/{document}', UpdatePatientDocumentController::class)->name('update')
                    ->can(DocumentPolicy::UPDATE, 'document');
                Route::delete('/{document}', DeletePatientDocumentController::class)->name('delete')
                    ->can(DocumentPolicy::DELETE, 'document');
                Route::get('/{document}/download', DownloadPatientDocumentController::class)->name('download')
                    ->can(DocumentPolicy::DOWNLOAD, 'document');
            });

        Route::prefix('plans')
            ->name('plans.')
            ->group(static function () {
                Route::get('/current', GetLastPatientPlanController::class)->name('view');
            });

        Route::prefix('/labs')
            ->name('labs.')
            ->group(static function () {
                Route::get('/', ListPatientLabsController::class)->name('index');
                Route::prefix('{lab}')
                    ->whereNumber('lab')
                    ->group(static function () {
                        Route::prefix('/documents')
                            ->name('documents.')
                            ->middleware('can:' . LabDocumentsPolicy::VIEW . ',lab')
                            ->group(static function () {
                                Route::get('/requisition', GetRequisitionPDFController::class)->name('requisition');
                                Route::get('/result', GetResultsPDFController::class)->name('result');
                            });
                    });
            });
    });

Route::middleware('guest')
    ->prefix('/password')
    ->name('password.')
    ->group(static function () {
        Route::post('/forgot', SendPasswordResetLinkController::class)->name('forgot');
        Route::post('/reset', ChangePasswordController::class)->name('reset');
        Route::post('/setup', ChangePasswordController::class)->name('setup');
    });


Route::prefix('intake-forms')
    ->name('intake-forms.')
    ->group(static function () {
        Route::post('/labs', LabsIntakeFormController::class)->name('labs');
    });

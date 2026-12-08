<?php

namespace WHMCS\Module\Addon\lkngatewaypreferences\App\Preferences\Events;

use WHMCS\Module\Addon\lkngatewaypreferences\App\Preferences\Services\PreferencesService;
use WHMCS\Module\Addon\lkngatewaypreferences\Helpers\Lang;
use WHMCS\Module\Addon\lkngatewaypreferences\Helpers\Logger;

final class UpdateClientPendingInvoicesGatewayEvent
{
    public static function run(int $clientId): void
    {
        if ($clientId <= 0) {
            return;
        }

        $allowedGateways = PreferencesService::getAllowed($clientId);

        if (count($allowedGateways) === 0) {
            return;
        }

        $invoices = localAPI(
            'GetInvoices',
            [
                'userid' => $clientId,
                'status' => 'Unpaid',
                'limitnum' => 200
            ]
        );

        $invoices = $invoices['invoices']['invoice'] ?? [];

        if (!is_array($invoices)) {
            return;
        }

        $updated = [];

        foreach ($invoices as $invoice) {
            if (!in_array($invoice['paymentmethod'], $allowedGateways, true)) {
                $response = localAPI(
                    'UpdateInvoice',
                    [
                        'invoiceid' => $invoice['id'],
                        'paymentmethod' => $allowedGateways[0]
                    ]
                );

                $updated[] = [
                    'id' => $invoice['id'],
                    'currentGateway' => $invoice['paymentmethod'],
                    'newGateway' => $allowedGateways[0],
                    'result' => $response['result'] ?? 'unknown'
                ];
            }
        }

        Logger::log(
            Lang::getModuleLang()['log_update_invoice_allowed_gateways'],
            ['clientId' => $clientId, 'updated' => $updated]
        );
    }
}

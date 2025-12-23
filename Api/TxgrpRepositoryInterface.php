<?php
/**
 * Copyright (C) EC Brands Corporation - All Rights Reserved
 * Contact Licensing@ECInternet.com for use guidelines
 */
declare(strict_types=1);

namespace ECInternet\Sage300TaxRules\Api;

interface TxgrpRepositoryInterface
{
    /**
     * Get TXGRP record by TaxGroup and TransactionType
     *
     * @param string $taxGroup
     * @param int    $transactionType
     *
     * @return \ECInternet\Sage300TaxRules\Api\Data\TxgrpInterface|null
     */
    public function get(string $taxGroup, int $transactionType);
}

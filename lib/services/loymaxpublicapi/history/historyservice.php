<?php

namespace Saray\Loymax\Services\LoymaxPublicApi\History;

use Saray\Loymax\Services\LoymaxPublicApi;

class HistoryService
{
    public function __construct(
        private LoymaxPublicApi $loymaxPublicApi,
    )
    {
    }

    public function query(
        int $offset,
        int $limit,
    )
    {
        $url = 'history?filter.count=' . $limit . '&filter.from=' . $offset;

        $response = $this->loymaxPublicApi->query(
            'GET',
            $url,
        );

        return $response;
    }
}
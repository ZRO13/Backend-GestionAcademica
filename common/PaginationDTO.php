<?php

class Pagination {
    private $page;
    private $limit;

    public function __construct($page = 1, $limit = 10) {
        $page = intval($page);
        $limit = intval($limit);

        if ($page <= 0) {
            throw new Exception("La página debe ser un número positivo");
        }

        if ($limit <= 0) {
            throw new Exception("El límite debe ser un número positivo");
        }

        $this->page = $page;
        $this->limit = $limit;
    }

    public function getPage() {
        return $this->page;
    }

    public function getLimit() {
        return $this->limit;
    }

    public function getOffset() {
        return ($this->page - 1) * $this->limit;
    }
}

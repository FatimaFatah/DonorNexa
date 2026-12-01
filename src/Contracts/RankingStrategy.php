<?php

namespace DonorNexa\Contracts;

interface RankingStrategy
{
    public function score(array $candidate, array $request): float;
}
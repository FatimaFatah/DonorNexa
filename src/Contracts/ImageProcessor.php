<?php

namespace DonorNexa\Contracts;

interface ImageProcessor
{

    public function process(string $sourcePath, string $targetPath, string $mime): void;
}

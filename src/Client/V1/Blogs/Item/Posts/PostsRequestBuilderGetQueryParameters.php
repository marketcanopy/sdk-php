<?php

namespace MarketCanopy\Sdk\Client\V1\Blogs\Item\Posts;

/**
 * Requires the API key permission `blogs.get`.
*/
class PostsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $authorId 
    */
    public ?string $authorId = null;
    
    /**
     * @var string|null $categoryId 
    */
    public ?string $categoryId = null;
    
    /**
     * @var string|null $dateFrom Filter by created date (inclusive start)
    */
    public ?string $dateFrom = null;
    
    /**
     * @var string|null $dateTo Filter by created date (inclusive end)
    */
    public ?string $dateTo = null;
    
    /**
     * @var float|null $limit Items per page
    */
    public ?float $limit = null;
    
    /**
     * @var float|null $page Page number (1-indexed)
    */
    public ?float $page = null;
    
    /**
     * @var string|null $q Full-text search
    */
    public ?string $q = null;
    
    /**
     * @var string|null $search Search query
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sortBy Sort field
    */
    public ?string $sortBy = null;
    
    /**
     * @var GetSortOrderQueryParameterType|null $sortOrder Sort order
    */
    public ?GetSortOrderQueryParameterType $sortOrder = null;
    
    /**
     * @var GetStatusQueryParameterType|null $status 
    */
    public ?GetStatusQueryParameterType $status = null;
    
    /**
     * @var string|null $tagId 
    */
    public ?string $tagId = null;
    
    /**
     * Instantiates a new PostsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $authorId 
     * @param string|null $categoryId 
     * @param string|null $dateFrom Filter by created date (inclusive start)
     * @param string|null $dateTo Filter by created date (inclusive end)
     * @param float|null $limit Items per page
     * @param float|null $page Page number (1-indexed)
     * @param string|null $q Full-text search
     * @param string|null $search Search query
     * @param string|null $sortBy Sort field
     * @param GetSortOrderQueryParameterType|null $sortOrder Sort order
     * @param GetStatusQueryParameterType|null $status 
     * @param string|null $tagId 
    */
    public function __construct(?string $authorId = null, ?string $categoryId = null, ?string $dateFrom = null, ?string $dateTo = null, ?float $limit = null, ?float $page = null, ?string $q = null, ?string $search = null, ?string $sortBy = null, ?GetSortOrderQueryParameterType $sortOrder = null, ?GetStatusQueryParameterType $status = null, ?string $tagId = null) {
        $this->authorId = $authorId;
        $this->categoryId = $categoryId;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->limit = $limit;
        $this->page = $page;
        $this->q = $q;
        $this->search = $search;
        $this->sortBy = $sortBy;
        $this->sortOrder = $sortOrder;
        $this->status = $status;
        $this->tagId = $tagId;
    }

}

<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Model;

use KiwiCommerce\Testimonials\Api\TestimonialRepositoryInterface;
use KiwiCommerce\Testimonials\Api\Data\TestimonialInterface;
use KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial as ResourceTestimonial;
use KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\CollectionFactory;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Api\SearchResultsInterfaceFactory;

class TestimonialRepository implements TestimonialRepositoryInterface
{
    /**
     * Resource model
     *
     * @var ResourceTestimonial
     */
    protected $resource;

    /**
     * Testimonial model factory
     *
     * @var TestimonialFactory
     */
    protected $testimonialFactory;

    /**
     * Collection factory
     *
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * Search results factory
     *
     * @var SearchResultsInterfaceFactory
     */
    protected $searchResultsFactory;

    /**
     * Constructor
     *
     * @param ResourceTestimonial $resource
     * @param TestimonialFactory $testimonialFactory
     * @param CollectionFactory $collectionFactory
     * @param SearchResultsInterfaceFactory $searchResultsFactory
     */
    public function __construct(
        ResourceTestimonial $resource,
        TestimonialFactory $testimonialFactory,
        CollectionFactory $collectionFactory,
        SearchResultsInterfaceFactory $searchResultsFactory
    ) {
        $this->resource = $resource;
        $this->testimonialFactory = $testimonialFactory;
        $this->collectionFactory = $collectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
    }

    /**
     * Save testimonial
     *
     * @param TestimonialInterface $testimonial
     * @return TestimonialInterface
     * @throws CouldNotSaveException
     */
    public function save(TestimonialInterface $testimonial)
    {
        try {
            $this->resource->save($testimonial);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__($exception->getMessage()));
        }
        return $testimonial;
    }

    /**
     * Get testimonial by ID
     *
     * @param int $testimonialId
     * @return TestimonialInterface
     * @throws NoSuchEntityException
     */
    public function getById($testimonialId)
    {
        $testimonial = $this->testimonialFactory->create();
        $this->resource->load($testimonial, $testimonialId);
        if (!$testimonial->getId()) {
            throw new NoSuchEntityException(__('Testimonial with id "%1" does not exist.', $testimonialId));
        }
        return $testimonial;
    }

    /**
     * Get testimonials list matching criteria
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return \Magento\Framework\Api\SearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria)
    {
        $collection = $this->collectionFactory->create();
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * Delete testimonial
     *
     * @param TestimonialInterface $testimonial
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(TestimonialInterface $testimonial)
    {
        try {
            $this->resource->delete($testimonial);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__($exception->getMessage()));
        }
        return true;
    }

    /**
     * Delete testimonial by id
     *
     * @param int $testimonialId
     * @return bool
     */
    public function deleteById($testimonialId)
    {
        return $this->delete($this->getById($testimonialId));
    }
}

<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use KiwiCommerce\Testimonials\Api\Data\TestimonialInterface;

interface TestimonialRepositoryInterface
{
    /**
     * Save Testimonial
     *
     * @param TestimonialInterface $testimonial
     * @return TestimonialInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(TestimonialInterface $testimonial);

    /**
     * Retrieve Testimonial by ID
     *
     * @param int $testimonialId
     * @return TestimonialInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById($testimonialId);

    /**
     * Retrieve testimonials matching criteria
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return \KiwiCommerce\Testimonials\Api\Data\TestimonialSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria);

    /**
     * Delete Testimonial
     *
     * @param TestimonialInterface $testimonial
     * @return bool
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(TestimonialInterface $testimonial);

    /**
     * Delete Testimonial by ID
     *
     * @param int $testimonialId
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($testimonialId);
}

<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Model;

use Magento\Framework\Model\AbstractModel;
use KiwiCommerce\Testimonials\Api\Data\TestimonialInterface;
use Magento\Framework\DataObject\IdentityInterface;

class Testimonial extends AbstractModel implements TestimonialInterface, IdentityInterface
{
    public const CACHE_TAG = 'kiwicommerce_testimonials';

    /**
     * Cache tag
     *
     * @var string
     */
    protected $_cacheTag = 'kiwicommerce_testimonials';

    /**
     * Event prefix
     *
     * @var string
     */
    protected $_eventPrefix = 'kiwicommerce_testimonials';

    /**
     * Initialize model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial::class);
    }

    /**
     * Return unique ID(s) for each object
     *
     * @return string[]
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    /**
     * Get testimonial ID
     *
     * @return int|null
     */
    public function getId()
    {
        return $this->getData(self::ENTITY_ID);
    }

    /**
     * Set testimonial ID
     *
     * @param int $id
     * @return $this
     */
    public function setId($id)
    {
        return $this->setData(self::ENTITY_ID, $id);
    }

    /**
     * Get company name
     *
     * @return string|null
     */
    public function getCompanyName()
    {
        return $this->getData(self::COMPANY_NAME);
    }

    /**
     * Set company name
     *
     * @param string $companyName
     * @return $this
     */
    public function setCompanyName($companyName)
    {
        return $this->setData(self::COMPANY_NAME, $companyName);
    }

    /**
     * Get name
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->getData(self::NAME);
    }

    /**
     * Set name
     *
     * @param string $name
     * @return $this
     */
    public function setName($name)
    {
        return $this->setData(self::NAME, $name);
    }

    /**
     * Get message
     *
     * @return string|null
     */
    public function getMessage()
    {
        return $this->getData(self::MESSAGE);
    }

    /**
     * Set message
     *
     * @param string $message
     * @return $this
     */
    public function setMessage($message)
    {
        return $this->setData(self::MESSAGE, $message);
    }

    /**
     * Get post/designation
     *
     * @return string|null
     */
    public function getPost()
    {
        return $this->getData(self::POST);
    }

    /**
     * Set post/designation
     *
     * @param string $post
     * @return $this
     */
    public function setPost($post)
    {
        return $this->setData(self::POST, $post);
    }

    /**
     * Get profile picture
     *
     * @return string|null
     */
    public function getProfilePic()
    {
        return $this->getData(self::PROFILE_PIC);
    }

    /**
     * Set profile picture
     *
     * @param string $profilePic
     * @return $this
     */
    public function setProfilePic($profilePic)
    {
        return $this->setData(self::PROFILE_PIC, $profilePic);
    }

    /**
     * Get status
     *
     * @return int|null
     */
    public function getStatus()
    {
        return $this->getData(self::STATUS);
    }

    /**
     * Set status
     *
     * @param int $status
     * @return $this
     */
    public function setStatus($status)
    {
        return $this->setData(self::STATUS, $status);
    }

    /**
     * Get created date
     *
     * @return string|null
     */
    public function getCreatedAt()
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * Set created date
     *
     * @param string $createdAt
     * @return $this
     */
    public function setCreatedAt($createdAt)
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * Get updated date
     *
     * @return string|null
     */
    public function getUpdatedAt()
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * Set updated date
     *
     * @param string $updatedAt
     * @return $this
     */
    public function setUpdatedAt($updatedAt)
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }
}

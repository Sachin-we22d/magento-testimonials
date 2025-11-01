<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Controller\Adminhtml\Testimonial;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use KiwiCommerce\Testimonials\Api\TestimonialRepositoryInterface;
use KiwiCommerce\Testimonials\Model\TestimonialFactory;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;

class Save extends Action
{
    public const ADMIN_RESOURCE = 'KiwiCommerce_Testimonials::testimonial_edit';

    /**
     * @var DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @var TestimonialFactory
     */
    protected $testimonialFactory;

     /**
      * @var TestimonialRepositoryInterface
      */
    protected $testimonialRepository;

    /**
     * Constructor
     *
     * @param Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param TestimonialFactory $testimonialFactory
     * @param TestimonialRepositoryInterface $testimonialRepository
     */
    public function __construct(
        Context $context,
        DataPersistorInterface $dataPersistor,
        TestimonialFactory $testimonialFactory,
        TestimonialRepositoryInterface $testimonialRepository,
    ) {
        $this->dataPersistor = $dataPersistor;
        $this->testimonialFactory = $testimonialFactory;
        $this->testimonialRepository = $testimonialRepository;
        parent::__construct($context);
    }

    /**
     * Save testimonial action
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        if (!$data) {
            return $resultRedirect->setPath('*/*/');
        }

        // Extract entity_id from proper location
        $id = $this->getRequest()->getParam('entity_id') ?: (isset($data['entity_id']) ? $data['entity_id'] : null);

        try {
            // Load or create model
            if ($id) {
                $model = $this->testimonialRepository->getById($id);
            } else {
                $model = $this->testimonialFactory->create();
            }

            // Handle image upload data
            if (isset($data['profile_pic'])) {
                if (is_array($data['profile_pic'])) {
                    if (!empty($data['profile_pic'][0]['name'])) {
                        $data['profile_pic'] = $data['profile_pic'][0]['name'];
                    } else {
                        // If no new image, keep existing or set null
                        $data['profile_pic'] = $model->getProfilePic();
                    }
                } elseif (empty($data['profile_pic'])) {
                    // Empty string should be null for database
                    $data['profile_pic'] = null;
                }
            }

            // Remove form metadata
            unset($data['form_key']);

            $model->setCompanyName($this->sanitizeString($data['company_name']));
            $model->setName($this->sanitizeString($data['name']));
            $model->setMessage($this->sanitizeString($data['message']));
            
            // Optional fields - can be null
            $model->setPost($this->sanitizeOptionalString($data['post'] ?? null));
            $model->setProfilePic($this->sanitizeOptionalString($data['profile_pic'] ?? null));
            
            // Status field - default to 0 if not set
            $model->setStatus(isset($data['status']) ? (int)$data['status'] : 0);

            // Save using repository
            $savedModel = $this->testimonialRepository->save($model);

            // Success message
            $this->messageManager->addSuccessMessage(__('The testimonial has been saved.'));
            $this->dataPersistor->clear('kiwicommerce_testimonials');

            // Redirect logic
            if ($this->getRequest()->getParam('back') === 'edit') {
                return $resultRedirect->setPath('*/*/edit', ['id' => $savedModel->getId(), '_current' => true]);
            }
            
            return $resultRedirect->setPath('*/*/');

        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage(
                $e,
                __('Something went wrong while saving the testimonial. Please check the log for details.')
            );
        }

        // Preserve data on error
        $this->dataPersistor->set('kiwicommerce_testimonials', $data);
        
        if ($id) {
            return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
        }
        
        return $resultRedirect->setPath('*/*/new');
    }

    /**
     * Sanitize required string fields
     *
     * Converts empty strings to actual value or throws error
     *
     * @param mixed $value
     * @return string
     */
    private function sanitizeString($value)
    {
        if ($value === null || $value === '') {
            return '';
        }
        return trim((string)$value);
    }

    /**
     * Sanitize optional string fields that can be null in database
     *
     * Empty strings are converted to null
     *
     * @param mixed $value
     * @return string|null
     */
    private function sanitizeOptionalString($value)
    {
        // If value is null, empty string, or whitespace only, return null for database
        if ($value === null || $value === '' || (is_string($value) && trim($value) === '')) {
            return null;
        }
        return trim((string)$value);
    }
}

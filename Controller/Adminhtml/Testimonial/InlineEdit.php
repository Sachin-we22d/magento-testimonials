<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Controller\Adminhtml\Testimonial;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use KiwiCommerce\Testimonials\Api\TestimonialRepositoryInterface;
use Magento\Framework\Controller\Result\JsonFactory;

class InlineEdit extends Action
{
    public const ADMIN_RESOURCE = 'KiwiCommerce_Testimonials::testimonial_edit';
    
    /**
     * @var TestimonialRepositoryInterface
     */
    protected $testimonialRepository;

    /**
     * @var JsonFactory
     */
    protected $jsonFactory;

    /**
     * Constructor
     *
     * @param Context $context
     * @param TestimonialRepositoryInterface $testimonialRepository
     * @param JsonFactory $jsonFactory
     */
    public function __construct(
        Context $context,
        TestimonialRepositoryInterface $testimonialRepository,
        JsonFactory $jsonFactory
    ) {
        $this->testimonialRepository = $testimonialRepository;
        $this->jsonFactory = $jsonFactory;
        parent::__construct($context);
    }
    
    /**
     * Inline edit action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $resultJson = $this->jsonFactory->create();
        $error = false;
        $messages = [];

        $postItems = $this->getRequest()->getParam('items', []);
        if (!($this->getRequest()->getParam('isAjax') && count($postItems))) {
            return $resultJson->setData([
                'messages' => [__('Please correct the data sent.')],
                'error' => true,
            ]);
        }

        foreach (array_keys($postItems) as $testimonialId) {
            try {
                $testimonial = $this->testimonialRepository->getById($testimonialId);
                $testimonial->setData(array_merge($testimonial->getData(), $postItems[$testimonialId]));
                $this->testimonialRepository->save($testimonial);
            } catch (\Exception $e) {
                $messages[] = $this->getErrorMessage($testimonial, $e);
                $error = true;
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error
        ]);
    }

    protected function getErrorMessage($testimonial, \Exception $e)
    {
        return __('[Testimonial ID: %1] %2', $testimonial->getId(), $e->getMessage());
    }
}

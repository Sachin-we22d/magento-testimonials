<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Controller\Adminhtml\Testimonial;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\CollectionFactory;

class ExportCsv extends Action
{
    public const ADMIN_RESOURCE = 'KiwiCommerce_Testimonials::testimonial_list';
    
    /**
     * @var FileFactory
     */
    protected $fileFactory;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * Constructor
     *
     * @param Context $context
     * @param FileFactory $fileFactory
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        Context $context,
        FileFactory $fileFactory,
        CollectionFactory $collectionFactory
    ) {
        $this->fileFactory = $fileFactory;
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context);
    }

     /**
      * Export CSV action
      *
      * @return \Magento\Framework\App\ResponseInterface
      */
    public function execute()
    {
        $fileName = 'testimonials_' . date('Y-m-d_H-i-s') . '.csv';
        $collection = $this->collectionFactory->create();

        $content = "id,company_name,name,message,post,profile_pic,status,created_at,updated_at\n";
        
        foreach ($collection as $item) {
            $content .= sprintf(
                '"%s","%s","%s","%s","%s","%s","%s","%s","%s"' . "\n",
                $item->getId(),
                $item->getCompanyName(),
                $item->getName(),
                str_replace('"', '""', $item->getMessage()),
                $item->getPost(),
                $item->getProfilePic(),
                $item->getStatus(),
                $item->getCreatedAt(),
                $item->getUpdatedAt()
            );
        }

        return $this->fileFactory->create(
            $fileName,
            $content,
            DirectoryList::VAR_DIR
        );
    }
}

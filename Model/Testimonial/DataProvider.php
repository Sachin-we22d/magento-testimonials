<?php
declare(strict_types=1);

namespace KiwiCommerce\Testimonials\Model\Testimonial;

use KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\CollectionFactory;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Store\Model\StoreManagerInterface;

class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * Collection 
     *
     * @var \KiwiCommerce\Testimonials\Model\ResourceModel\Testimonial\Collection
     */
    protected $collection;

    /**
     * Data persistor
     *
     * @var DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * Loaded data cache
     *
     * @var array
     */
    protected $loadedData;

    /**
     * Store manager
     *
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * DataProvider constructor.
     *
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param StoreManagerInterface $storeManager
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        DataPersistorInterface $dataPersistor,
        StoreManagerInterface $storeManager,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        $this->storeManager = $storeManager;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Retrieve data for UI component
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        $items = $this->collection->getItems();
        foreach ($items as $testimonial) {
            $testimonialData = $testimonial->getData();
            
            // Handle image data for form
            if (isset($testimonialData['profile_pic'])) {
                $imageName = $testimonialData['profile_pic'];
                unset($testimonialData['profile_pic']);
                $testimonialData['profile_pic'] = [
                    [
                        'name' => $imageName,
                        'url' => $this->getMediaUrl() . 'testimonials/' . $imageName
                    ]
                ];
            }
            
            $this->loadedData[$testimonial->getId()] = $testimonialData;
        }

        $data = $this->dataPersistor->get('kiwicommerce_testimonials');
        if (!empty($data)) {
            $testimonial = $this->collection->getNewEmptyItem();
            $testimonial->setData($data);
            $this->loadedData[$testimonial->getId()] = $testimonial->getData();
            $this->dataPersistor->clear('kiwicommerce_testimonials');
        }

        return $this->loadedData;
    }

    /**
     * Get media base URL
     *
     * @return string
     */
    protected function getMediaUrl()
    {
        return $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
    }
}

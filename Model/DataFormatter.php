<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Model;

use Yu\NovaPoshta\Api\Data\CityInterface;
use Yu\NovaPoshta\Api\Data\DeliveryInterface;
use Yu\NovaPoshta\Api\Data\InternetDocumentInterface;
use Yu\NovaPoshta\Api\Data\StreetInterface;
use Yu\NovaPoshta\Api\Data\WarehouseInterface;

/**
 * Module data objects as arrays of the GraphQL types.
 */
class DataFormatter
{
    /**
     * `NovaPoshtaCity` fields.
     *
     * @param CityInterface $city
     * @return array
     */
    public function city(CityInterface $city): array
    {
        return [
            'ref' => $city->getRef(),
            'name' => $city->getName(),
            'type' => $city->getType(),
            'area' => $city->getArea(),
            'warehouse_count' => $city->getWarehouseCount(),
        ];
    }

    /**
     * `NovaPoshtaStreet` fields.
     *
     * @param StreetInterface $street
     * @return array
     */
    public function street(StreetInterface $street): array
    {
        return [
            'ref' => $street->getRef(),
            'name' => $street->getName(),
            'type' => $street->getType(),
        ];
    }

    /**
     * `NovaPoshtaWarehouse` fields.
     *
     * @param WarehouseInterface $warehouse
     * @return array
     */
    public function warehouse(WarehouseInterface $warehouse): array
    {
        return [
            'ref' => $warehouse->getRef(),
            'number' => $warehouse->getNumber(),
            'category' => $warehouse->getCategory(),
            'name' => $warehouse->getName(),
            'address' => $warehouse->getAddress(),
            'postcode' => $warehouse->getPostcode(),
            'max_weight' => $warehouse->getMaxWeight(),
            'has_payment_access' => $warehouse->hasPaymentAccess(),
            'schedule' => $warehouse->getSchedule(),
            'latitude' => $warehouse->getLatitude(),
            'longitude' => $warehouse->getLongitude(),
            'for_residents_only' => $warehouse->isForResidentsOnly(),
        ];
    }

    /**
     * `NovaPoshtaDelivery` fields.
     *
     * @param DeliveryInterface $delivery
     * @return array
     */
    public function delivery(DeliveryInterface $delivery): array
    {
        return [
            'service_type' => $delivery->getServiceType(),
            'city_ref' => $delivery->getCityRef(),
            'warehouse_ref' => $delivery->getWarehouseRef(),
            'warehouse_name' => $delivery->getWarehouseName(),
            'street_ref' => $delivery->getStreetRef(),
            'street_name' => $delivery->getStreetName(),
            'house' => $delivery->getHouse(),
            'flat' => $delivery->getFlat(),
        ];
    }

    /**
     * Only what the customer may see: no Ref, cost or cash on delivery amount.
     *
     * @param InternetDocumentInterface $document
     * @return array
     */
    public function waybill(InternetDocumentInterface $document): array
    {
        return [
            'number' => $document->getNumber(),
            'status_code' => $document->getStatusCode(),
            'status_text' => $document->getStatusText(),
            'status_updated_at' => $document->getStatusUpdatedAt(),
            'estimated_delivery_date' => $document->getEstimatedDeliveryDate(),
            'is_final' => $document->isFinal(),
        ];
    }
}

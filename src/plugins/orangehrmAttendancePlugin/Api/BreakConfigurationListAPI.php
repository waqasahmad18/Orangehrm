<?php
/**
 * OrangeHRM is a comprehensive Human Resource Management (HRM) System that captures
 * all the essential functionalities required for any enterprise.
 * Copyright (C) 2006 OrangeHRM Inc., http://www.orangehrm.com
 *
 * OrangeHRM is free software: you can redistribute it and/or modify it under the terms of
 * the GNU General Public License as published by the Free Software Foundation, either
 * version 3 of the License, or (at your option) any later version.
 *
 * OrangeHRM is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
 * without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along with OrangeHRM.
 * If not, see <https://www.gnu.org/licenses/>.
 */

namespace OrangeHRM\Attendance\Api;

use OrangeHRM\Attendance\Api\Model\BreakConfigurationModel;
use OrangeHRM\Attendance\Service\EmployeeBreakService;
use OrangeHRM\Core\Api\CommonParams;
use OrangeHRM\Core\Api\V2\CrudEndpoint;
use OrangeHRM\Core\Api\V2\Endpoint;
use OrangeHRM\Core\Api\V2\EndpointCollectionResult;
use OrangeHRM\Core\Api\V2\EndpointResult;
use OrangeHRM\Core\Api\V2\Validator\ParamRuleCollection;

class BreakConfigurationListAPI extends Endpoint implements CrudEndpoint
{
    /**
     * @var EmployeeBreakService|null
     */
    private ?EmployeeBreakService $employeeBreakService = null;

    /**
     * @return EmployeeBreakService
     */
    public function getEmployeeBreakService(): EmployeeBreakService
    {
        if (!$this->employeeBreakService instanceof EmployeeBreakService) {
            $this->employeeBreakService = new EmployeeBreakService();
        }
        return $this->employeeBreakService;
    }

    /**
     * @OA\Get(
     *     path="/api/v2/attendance/breaks/configurations",
     *     tags={"Attendance/Break Configuration"},
     *     summary="Get All Active Break Configurations",
     *     operationId="get-all-active-break-configurations",
     *     @OA\Response(
     *         response="200",
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(type="object")),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     *
     * @inheritDoc
     */
    public function getAll(): EndpointResult
    {
        $breakConfigurations = $this->getEmployeeBreakService()->getAllActiveBreakConfigurations();
        
        $data = [];
        foreach ($breakConfigurations as $config) {
            $data[] = [
                'id' => $config->getId(),
                'name' => $config->getName(),
                'breakType' => $config->getBreakType(),
                'maxDurationMinutes' => $config->getMaxDurationMinutes(),
                'isActive' => $config->isActive()
            ];
        }

        return new EndpointCollectionResult(
            BreakConfigurationModel::class,
            $breakConfigurations
        );
    }

    /**
     * @inheritDoc
     */
    public function getValidationRuleForGetAll(): ParamRuleCollection
    {
        $paramRules = new ParamRuleCollection();
        $paramRules->addExcludedParamKey(CommonParams::PARAMETER_ID);
        return $paramRules;
    }

    /**
     * @inheritDoc
     */
    public function create(): EndpointResult
    {
        throw $this->getNotImplementedException();
    }

    /**
     * @inheritDoc
     */
    public function getValidationRuleForCreate(): ParamRuleCollection
    {
        throw $this->getNotImplementedException();
    }

    /**
     * @inheritDoc
     */
    public function getOne(): EndpointResult
    {
        throw $this->getNotImplementedException();
    }

    /**
     * @inheritDoc
     */
    public function getValidationRuleForGetOne(): ParamRuleCollection
    {
        throw $this->getNotImplementedException();
    }

    /**
     * @inheritDoc
     */
    public function update(): EndpointResult
    {
        throw $this->getNotImplementedException();
    }

    /**
     * @inheritDoc
     */
    public function getValidationRuleForUpdate(): ParamRuleCollection
    {
        throw $this->getNotImplementedException();
    }

    /**
     * @inheritDoc
     */
    public function delete(): EndpointResult
    {
        throw $this->getNotImplementedException();
    }

    /**
     * @inheritDoc
     */
    public function getValidationRuleForDelete(): ParamRuleCollection
    {
        throw $this->getNotImplementedException();
    }
}

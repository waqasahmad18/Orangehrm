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

use Exception;
use OrangeHRM\Attendance\Api\Model\EmployeeBreakModel;
use OrangeHRM\Attendance\Service\EmployeeBreakService;
use OrangeHRM\Core\Api\CommonParams;
use OrangeHRM\Core\Api\V2\Endpoint;
use OrangeHRM\Core\Api\V2\EndpointResourceResult;
use OrangeHRM\Core\Api\V2\EndpointResult;
use OrangeHRM\Core\Api\V2\ParameterBag;
use OrangeHRM\Core\Api\V2\ResourceEndpoint;
use OrangeHRM\Core\Api\V2\CollectionEndpoint;
use OrangeHRM\Core\Api\V2\Validator\ParamRuleCollection;
use OrangeHRM\Core\Traits\Auth\AuthUserTrait;

class EndBreakAPI extends Endpoint implements ResourceEndpoint, CollectionEndpoint
{
    use AuthUserTrait;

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
     * @OA\Post(
     *     path="/api/v2/attendance/breaks/end",
     *     tags={"Attendance/Employee Break"},
     *     summary="End an Active Employee Break",
     *     operationId="end-an-active-employee-break",
     *     @OA\Response(
     *         response="200",
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     *
     * @inheritDoc
     */
    public function getOne(): EndpointResult
    {
        return $this->create();
    }

    public function create(): EndpointResult
    {
        $empNumber = $this->getAuthUser()->getEmpNumber();
        try {
            $employeeBreak = $this->getEmployeeBreakService()->endBreak($empNumber);
            return new EndpointResourceResult(EmployeeBreakModel::class, $employeeBreak, new ParameterBag([CommonParams::PARAMETER_EMP_NUMBER => $empNumber]));
        } catch (Exception $e) {
            throw $this->getBadRequestException($e->getMessage());
        }
    }

    public function getAll(): EndpointResult
    {
        throw $this->getNotImplementedException();
    }

    public function getValidationRuleForGetAll(): ParamRuleCollection
    {
        throw $this->getNotImplementedException();
    }

    /**
     * @inheritDoc
     */
    public function getValidationRuleForGetOne(): ParamRuleCollection
    {
        $paramRules = new ParamRuleCollection();
        $paramRules->addExcludedParamKey(CommonParams::PARAMETER_ID);
        return $paramRules;
    }

    public function getValidationRuleForCreate(): ParamRuleCollection
    {
        return $this->getValidationRuleForGetOne();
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

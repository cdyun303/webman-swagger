<?php
/**
 * ResponseSchema
 * @author cdyun(121625706@qq.com)
 * @date 2026/10/16 22:49
 */

declare (strict_types=1);

namespace plugin\swagger\app\common\schemas;

use OpenApi\Attributes as OA;
use OpenApi\Undefined;
use plugin\swagger\app\common\Util;

/**
 * 响应 Schema
 */
final class ResponseSchema
{
    public const SUCCESS_CODE = 0;
    public const ERROR_CODE = -1;

    /**
     * 统一响应包装格式 Schema：{code, message, data}.
     */
    public static function success(bool $page = false, mixed $data = null): OA\Schema
    {
        if (
            is_array($data) &&
            !empty($data) &&
            (!isset($data['property']) || !isset($data['type']))
        ) {
            throw new \RuntimeException('缺少属性或类型');
        }
        $code ??= Util::getConfig('processor.response.code.success', self::SUCCESS_CODE);
        $properties = [
            new OA\Property(property: 'code', description: '业务状态码', type: 'integer', example: $code),
            new OA\Property(property: 'message', type: 'string', example: '操作成功'),
        ];
        if ($page) {
            $properties[] = new OA\Property(
                property: 'data',
                properties: [
                    new OA\Property(
                        property: $data['property'] ?? 'items',
                        type: $data['type'] ?? 'array',
                        items: new OA\Items(properties: self::buildProperty($data['properties'] ?? [], []), type: 'object'),
                    ),
                    new OA\Property(property: 'total', type: 'integer', example: 0),
                ],
                type: 'object',
            );
        } else {
            if ($data !== null && is_array($data) && $data !== []) {
                if ($data['type'] === 'array') {
                    $properties[] = new OA\Property(
                        property: $data['property'],
                        type: $data['type'],
                        items: new OA\Items(properties: self::buildProperty($data['properties'] ?? [], []), type: 'object'),
                    );
                }
                if ($data['type'] === 'object') {
                    $properties[] = new OA\Property(
                        property: $data['property'],
                        properties: self::buildProperty($data['properties'] ?? [], []),
                        type: $data['type'],
                    );
                }
            } else {
                $properties[] = new OA\Property(property: 'data', description: '数据', type: 'string', example: $data);
            }
        }
        return new OA\Schema(
            properties: $properties,
            type: 'object',
        );
    }

    /**
     * 错误响应包装格式 Schema.
     */
    public static function error(): OA\Schema
    {
        $code ??= Util::getConfig('processor.response.code.error', self::ERROR_CODE);
        return new OA\Schema(
            properties: [
                new OA\Property(property: 'code', description: '业务状态码', type: 'integer', example: $code),
                new OA\Property(property: 'message', type: 'string', example: '操作失败'),
            ],
            type: 'object',
        );
    }

    /**
     * 构建data数据 Property.
     */
    private static function buildProperty(array $data, array $schema)
    {
        if (empty($data)) {
            return $schema;
        }
        foreach ($data as $key => $vo) {
            if (!$vo['property'] || !$vo['type']) {
                throw new \RuntimeException('缺少属性或类型');
            }
            $example = $vo['example'] ?? Undefined::UNDEFINED;
            $description = $vo['description'] ?? Undefined::UNDEFINED;
            $properties = $vo['properties'] ?? [];

            if ($vo['type'] === 'array') {
                $schema[] = new OA\Property(
                    property: $vo['property'],
                    description: $description,
                    type: $vo['type'],
                    items: new OA\Items(properties: self::buildProperty($properties, []), type: 'object'),
                    example: $example,
                );
            } else if ($properties && is_array($properties) && $properties !== []) {
                $schema[] = new OA\Property(
                    property: $vo['property'],
                    description: $description,
                    properties: self::buildProperty($properties, []),
                    type: $vo['type'],
                    example: $example,
                );
            } else {
                $schema[] = new OA\Property(
                    property: $vo['property'],
                    description: $description,
                    type: $vo['type'],
                    example: $example,
                );
            }
        }

        return $schema;
    }
}
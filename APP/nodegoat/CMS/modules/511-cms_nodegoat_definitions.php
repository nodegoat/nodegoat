<?php

/**
 * nodegoat - web-based data management, network analysis & visualisation environment.
 * Copyright (C) 2026 LAB1100.
 * 
 * nodegoat runs on 1100CC (http://lab1100.com/1100cc).
 * 
 * See http://nodegoat.net/release for the latest version of nodegoat and its license.
 */

DB::setTable('DEF_NODEGOAT_TYPES', DATABASE_NODEGOAT_CONTENT.'.def_types');
DB::setTable('DEF_NODEGOAT_TYPE_DEFINITIONS', DATABASE_NODEGOAT_CONTENT.'.def_type_definitions');
DB::setTable('DEF_NODEGOAT_TYPE_OBJECT_DESCRIPTIONS', DATABASE_NODEGOAT_CONTENT.'.def_type_object_descriptions');
DB::setTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DETAILS', DATABASE_NODEGOAT_CONTENT.'.def_type_object_sub_details');
DB::setTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DESCRIPTIONS', DATABASE_NODEGOAT_CONTENT.'.def_type_object_sub_descriptions');
DB::setTable('DEF_NODEGOAT_TYPE_OBJECT_NAME_PATH', DATABASE_NODEGOAT_CONTENT.'.def_type_object_name_path');
DB::setTable('DEF_NODEGOAT_TYPE_OBJECT_SEARCH_PATH', DATABASE_NODEGOAT_CONTENT.'.def_type_object_search_path');

DB::setTable('DATA_NODEGOAT_TYPE_OBJECTS', DATABASE_NODEGOAT_CONTENT.'.data_type_objects');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_definitions');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_REFERENCES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_definitions_references');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_MODULES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_definitions_modules');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_definitions_vectors');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_subs');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DATE', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_date');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DATE_CHRONOLOGY', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_date_chronology');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_LOCATION_GEOMETRY', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_location_geometry');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_definitions');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_REFERENCES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_definitions_references');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_MODULES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_definitions_modules');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_definitions_vectors');

DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_VERSION', DATABASE_NODEGOAT_CONTENT.'.data_type_object_version');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITION_VERSION', DATABASE_NODEGOAT_CONTENT.'.data_type_object_definition_version');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_VERSION', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_version');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITION_VERSION', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_definition_version');

DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITION_OBJECTS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_definition_objects');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITION_OBJECTS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_definition_objects');

DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SOURCES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sources');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITION_SOURCES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_definition_sources');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_SOURCES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_sources');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITION_SOURCES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_sub_definition_sources');

DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_MODULE_STATUS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_definitions_module_status');

DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_ANALYSES', DATABASE_NODEGOAT_CONTENT.'.data_type_object_analyses');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_ANALYSIS_STATUS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_analysis_status');

DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_STATUS', DATABASE_NODEGOAT_CONTENT.'.data_type_object_status');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_DISCUSSION', DATABASE_NODEGOAT_CONTENT.'.data_type_object_discussion');
DB::setTable('DATA_NODEGOAT_TYPE_OBJECT_LOCK', DATABASE_NODEGOAT_CONTENT.'.data_type_object_lock');

DB::setTable('CACHE_NODEGOAT_TYPE_OBJECT_SUB_DATE_PATH', DATABASE_NODEGOAT_CONTENT.'.cache_type_object_sub_date_path');
DB::setTable('CACHE_NODEGOAT_TYPE_OBJECT_SUB_DATE', DATABASE_NODEGOAT_CONTENT.'.cache_type_object_sub_date');
DB::setTable('CACHE_NODEGOAT_TYPE_OBJECT_SUB_LOCATION_PATH', DATABASE_NODEGOAT_CONTENT.'.cache_type_object_sub_location_path');
DB::setTable('CACHE_NODEGOAT_TYPE_OBJECT_SUB_LOCATION', DATABASE_NODEGOAT_CONTENT.'.cache_type_object_sub_location');

define('DIR_TYPE_OBJECT_MEDIA', DIR_UPLOAD.'media/');
define('DIR_HOME_TYPE_OBJECT_MEDIA', DIR_ROOT_STORAGE.DIR_HOME.DIR_TYPE_OBJECT_MEDIA);

class cms_nodegoat_definitions extends base_module {

	public static function moduleProperties() {
		static::$label = false;
		static::$parent_label = false;
	}
	
	public static $num_graph_analysis_timeout_status = (60 * 60 * 2);
	public static $num_information_retrieval_timeout_status = (60 * 60 * 2);
	
	public static function backupProperties() {
		return [
			'nodegoat' => [
				'label' => getLabel('lbl_backup_nodegoat'),
				'database' => DATABASE_NODEGOAT_CONTENT,
				'tables' => [],
				'download' => true
			]
		];
	}
	
	public static function jobProperties() {
		return [
			'cleanTypesObjects' => [
				'label' => 'nodegoat '.getLabel('lbl_cleanup_objects'),
				'options' => false,
			],
			'cleanOrphans' => [
				'label' => 'nodegoat '.getLabel('lbl_cleanup_orphans'),
				'options' => function($arr_options) {
					return '<label>'.getLabel('lbl_model').'</label><input type="checkbox" name="options[model]" value="1"'.($arr_options['model'] ? ' checked="checked"' :'').' />'
						.'<label>'.getLabel('lbl_data').'</label><input type="checkbox" name="options[data]" value="1"'.($arr_options['data'] ? ' checked="checked"' :'').' />'
						.'<label>'.getLabel('lbl_media').'</label><input type="checkbox" name="options[media]" value="1"'.($arr_options['media'] ? ' checked="checked"' :'').' />';
				}
			],
			'buildTypesObjectsCache' => [
				'label' => 'nodegoat '.getLabel('lbl_cache_objects').' ('.getLabel('lbl_reset').')',
				'options' => false,
			],
			'cacheTypesObjects' => [
				'label' => 'nodegoat '.getLabel('lbl_cache_objects'),
				'options' => function($arr_options) {
					return '<label>'.getLabel('lbl_reset').'</label><input type="checkbox" name="options[reset]" value="1"'.($arr_options['reset'] ? ' checked="checked"' :'').' />';
				}
			],
			'runReversals' => [
				'label' => 'nodegoat '.StoreType::getTypeClassName(StoreType::TYPE_CLASS_REVERSAL, true),
				'options' => false
			],
			'runReversalsSelection' => [
				'label' => 'nodegoat '.StoreType::getTypeClassName(StoreType::TYPE_CLASS_REVERSAL, true).' ('.getLabel('lbl_select').')',
				'options' => function($arr_options) {
					
					$arr_values = [];
					
					if ($arr_options['type_ids']) {
						
						$arr_types = StoreType::getTypes($arr_options['type_ids'], StoreType::TYPE_CLASS_REVERSAL);
						
						$arr_values = [];
						
						foreach ($arr_types as $type_id => $arr_type) {
							$arr_values[$type_id] = Labels::parseTextVariables($arr_type['name']);
						}
					}

					return '<fieldset><ul>
						<li>
							<label>'.StoreType::getTypeClassName(StoreType::TYPE_CLASS_REVERSAL, true).'</label>
							<div>'.cms_general::createMultiSelect('options[type_ids]', 'y:cms_nodegoat_definitions:get_type-reversal', $arr_values, false, ['list' => true]).'</div>
						</li>
						<li>
							<label>'.getLabel('lbl_reset').'</label>
							<input type="checkbox" name="options[reset]" value="1"'.($arr_options['reset'] ? ' checked="checked"' :'').' />
						</li>
					</ul></fieldset>';
				}
			],
			'runGraphAnalysisService' => [
				'label' => 'nodegoat '.getLabel('lbl_analysis').' '.getLabel('lbl_service'),
				'service' => true,
				'options' => function($arr_options) {
					return '<fieldset><ul>
						<li><label>'.getLabel('lbl_server_host_port').'</label><input type="text" name="options[port]" value="'.$arr_options['port'].'" /></li>
					</ul></fieldset>';
				}
			],
			'runInformationRetrievalService' => [
				'label' => 'nodegoat '.getLabel('lbl_information_retrieval').' '.getLabel('lbl_service'),
				'service' => true,
				'options' => function($arr_options) {
					return '<fieldset><ul>
						<li><label>'.getLabel('lbl_server_host_port').'</label><input type="text" name="options[port]" value="'.$arr_options['port'].'" /></li>
					</ul></fieldset>';
				}
			],
			'buildInformationRetrievalIndex' => [
				'label' => 'nodegoat '.getLabel('lbl_information_retrieval').' Index ('.getLabel('lbl_reset').')',
				'options' => false,
			],
			'runInformationRetrievalIndexing' => [
				'label' => 'nodegoat '.getLabel('lbl_information_retrieval').' Index',
				'options' => function($arr_options) {
					return '<label>'.getLabel('lbl_reset').'</label><input type="checkbox" name="options[reset]" value="1"'.($arr_options['reset'] ? ' checked="checked"' :'').' />';
				}
			]
		];
	}
	
	public static function setupProperties() {
		
		return [
			'nodegoat_database_functions' => [
				'label' => 'Configure nodegoat database functions.',
				'run' => function() {
					
					GenerateTypeObjects::setSQLFunctionObjectSubDate();
					
					if (DB::ENGINE_IS_MARIADB) { // MariaDB does not have ST_MakeEnvelope: https://mariadb.com/docs/release-notes/community-server/about/compatibility-and-differences/function-differences-between-mariadb-and-mysql/function-differences-between-mariadb-11-4-and-mysql-8-0
						
						DB::queryMulti("
							DROP FUNCTION IF EXISTS ".DATABASE_NODEGOAT_TEMP.".ST_MakeEnvelope;

							CREATE FUNCTION ".DATABASE_NODEGOAT_TEMP.".ST_MakeEnvelope(pt1 GEOMETRY, pt2 GEOMETRY)
								RETURNS GEOMETRY
								DETERMINISTIC READS SQL DATA
								LANGUAGE SQL
								BEGIN
									RETURN ST_Envelope(ST_GeomFromText(
										CONCAT('GEOMETRYCOLLECTION(', ST_AsText(pt1), ',', ST_AsText(pt2), ')')
										, ST_SRID(pt1))
									);
								END
							;
						");
					}
				},
				'transform' => false
			],
			'nodegoat_vector' => [
				'label' => 'Initialise nodegoat vector support.',
				'run' => function() {
					
					if (!Settings::get('value_type_vector', 'support')) {
						return;
					}
					
					if (DB::ENGINE_IS_MYSQL) {
						
						$str_sql = "
							ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." MODIFY embed_normalise VECTOR(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.") NOT NULL;
							ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." MODIFY embed_normalise VECTOR(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.") NOT NULL;
						";
					} else {
						
						$str_sql = "
							ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." ALTER embed_normalise TYPE vector(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.") USING embed_normalise::vector(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.");
							ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." ALTER embed_normalise TYPE vector(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.") USING embed_normalise::vector(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.");
						";
					}
					
					DB::queryMulti($str_sql);
				},
				'transform' => true
			]
		];
	}
	
	public function commands($method, $id, $value = '') {
		
		if ($method == "get_type") {
			
			$type_id = (int)$value;
			
			$arr = [];
			
			if ($type_id) {
				
				$class = ($id == 'reversal' ? StoreType::TYPE_CLASS_REVERSAL : ($id == 'classification' ? StoreType::TYPE_CLASS_CLASSIFICATION : ($id == 'type' ? StoreType::TYPE_CLASS_TYPE : false)));
				$arr_type = StoreType::getTypes($type_id, $class);
				
				$type_id = $arr_type['id'];
				
				if ($type_id) {
					
					$arr[] = ['id' => $type_id, 'label' => Labels::parseTextVariables($arr_type['name']), 'value' => Labels::parseTextVariables($arr_type['name'])];
				}
			}
			
			if (!$type_id) {
				
				$arr[] = ['id' => '', 'label' => getLabel('msg_no_results'), 'value' => ''];
			}

			$this->html = $arr;
		}
	}

	public static function cleanOrphansModel() {
					
		$arr = [
			['delete' => [DB::getTable('DEF_NODEGOAT_TYPE_DEFINITIONS'), 'type_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPES'), 'id'], 'clause' => 'type_id > 0'],
			['delete' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_DESCRIPTIONS'), 'type_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPES'), 'id'], 'clause' => 'type_id > 0'],
			['delete' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DETAILS'), 'type_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPES'), 'id'], 'clause' => 'type_id > 0'],
			['delete' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DESCRIPTIONS'), 'object_sub_details_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DETAILS'), 'id'], 'clause' => 'object_sub_details_id > 0'],
			
			['delete' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_NAME_PATH'), 'type_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPES'), 'id'], 'clause' => 'type_id > 0'],
			['delete' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SEARCH_PATH'), 'type_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPES'), 'id'], 'clause' => 'type_id > 0'],
		];
		
		DBFunctions::cleanupTables($arr);
	}
	
	public static function cleanOrphansData() {
			
		$arr = [
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'type_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPES'), 'id'], 'clause' => 'type_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_STATUS'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DISCUSSION'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_LOCK'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_VERSION'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SOURCES'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_ANALYSES'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']], // Would need additional check for Analysis ID and Project ID, same for DATA_NODEGOAT_TYPE_OBJECT_ANALYSIS_STATUS
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS'), 'object_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_DESCRIPTIONS'), 'id'], 'clause' => 'object_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_REFERENCES'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_REFERENCES'), 'object_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_DESCRIPTIONS'), 'id'], 'clause' => 'object_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_MODULES'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_MODULES'), 'object_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_DESCRIPTIONS'), 'id'], 'clause' => 'object_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_MODULE_STATUS'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_MODULE_STATUS'), 'object_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_DESCRIPTIONS'), 'id'], 'clause' => 'object_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS'), 'object_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_DESCRIPTIONS'), 'id'], 'clause' => 'object_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITION_OBJECTS'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITION_VERSION'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITION_SOURCES'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'object_sub_details_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DETAILS'), 'id'], 'clause' => 'object_sub_details_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DATE'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DATE_CHRONOLOGY'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_LOCATION_GEOMETRY'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_VERSION'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_SOURCES'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS'), 'object_sub_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DESCRIPTIONS'), 'id'], 'clause' => 'object_sub_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_REFERENCES'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_REFERENCES'), 'object_sub_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DESCRIPTIONS'), 'id'], 'clause' => 'object_sub_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_MODULES'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_MODULES'), 'object_sub_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DESCRIPTIONS'), 'id'], 'clause' => 'object_sub_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS'), 'object_sub_description_id'], 'test' => [DB::getTable('DEF_NODEGOAT_TYPE_OBJECT_SUB_DESCRIPTIONS'), 'id'], 'clause' => 'object_sub_description_id > 0'],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITION_OBJECTS'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITION_VERSION'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITION_SOURCES'), 'object_sub_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUBS'), 'id']],
			
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SOURCES'), 'ref_object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id'], 'clause_not_empty' => true],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_REFERENCES'), 'ref_object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id'], 'clause_not_empty' => true],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITION_OBJECTS'), 'ref_object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id'], 'clause_not_empty' => true],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITION_SOURCES'), 'ref_object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id'], 'clause_not_empty' => true],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_SOURCES'), 'ref_object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id'], 'clause_not_empty' => true],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_REFERENCES'), 'ref_object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id'], 'clause_not_empty' => true],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITION_OBJECTS'), 'ref_object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id'], 'clause_not_empty' => true],
			['delete' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITION_SOURCES'), 'ref_object_id'], 'test' => [DB::getTable('DATA_NODEGOAT_TYPE_OBJECTS'), 'id'], 'clause_not_empty' => true]
		];
		
		DBFunctions::cleanupTables($arr);
	}
	
	public static function cleanOrphansMedia() {
		
		$arr_types = StoreType::getTypes();
		
		$arr_type_object_descriptions = StoreType::getTypesObjectValueTypeDescriptions('media', array_keys($arr_types));
		
		$arr_files_collect = [];
		$arr_object_description_ids = [];
		$arr_object_sub_description_ids = [];
		
		foreach ($arr_type_object_descriptions as $type_id => $arr_object_descriptions) {
			
			if ($arr_object_descriptions['object_descriptions']) {
				
				foreach ($arr_object_descriptions['object_descriptions'] as $object_description_id) {
					
					$arr_object_description_ids[] = $object_description_id;
				}
			}
			
			if ($arr_object_descriptions['object_sub_details']) {
				
				foreach ($arr_object_descriptions['object_sub_details'] as $object_sub_details_id => $arr_object_sub_details) {
					
					foreach ($arr_object_sub_details['object_sub_descriptions'] as $object_sub_description_id) {
						
						$arr_object_sub_description_ids[] = $object_sub_description_id;
					}
				}
			}
		}
		
		if ($arr_object_description_ids) {
			
			$res = DB::query("SELECT ".StoreType::getValueTypeValue('media')."
				FROM ".DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS').StoreType::getValueTypeTable('media')." nodegoat_to_def
					WHERE
						nodegoat_to_def.object_description_id IN (".implode(',', $arr_object_description_ids).")
						AND nodegoat_to_def.".StoreType::getValueTypeValue('media')." != ''
						AND nodegoat_to_def.active = TRUE
			");
			
			while ($arr_row = $res->fetchRow()) {
				$arr_files_collect[$arr_row[0]] = $arr_row[0];
			}
		}
		
		if ($arr_object_sub_description_ids) {
			
			$res = DB::query("SELECT ".StoreType::getValueTypeValue('media')."
				FROM ".DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS').StoreType::getValueTypeTable('media')." nodegoat_tos_def
					WHERE
						nodegoat_tos_def.object_sub_description_id IN (".implode(',', $arr_object_sub_description_ids).")
						AND nodegoat_tos_def.".StoreType::getValueTypeValue('media')." != ''
						AND nodegoat_tos_def.active = TRUE
			");
			
			while ($arr_row = $res->fetchRow()) {
				$arr_files_collect[$arr_row[0]] = $arr_row[0];
			}
		}

		$iterator_files = new DirectoryIterator(DIR_HOME_TYPE_OBJECT_MEDIA);
		
		$arr_delete = [];
		
		foreach ($iterator_files as $file) {
				
			if (!$file->isFile()) {
				continue;
			}
			
			$str_file = $file->getFilename();
					
			if (isset($arr_files_collect[$str_file])) {
				continue;
			}
			
			$arr_delete[] = $str_file;
		}
				
		foreach ($arr_delete as $str_file) {
			
			FileStore::deleteFile(DIR_HOME_TYPE_OBJECT_MEDIA.$str_file);
		}
		
		message('Cleaned up '.count($arr_delete).' files.', 'FILES', LOG_BOTH, arr2String($arr_delete, PHP_EOL));
	}
	
	// Caching
	
	public static function cacheTypesObjects($arr_options = []) {
		
		$do_rebuild = true;
		
		if (!$arr_options['reset']) {
			
			$is_updated = FilterTypeObjects::getTypesUpdatedAfter(null, [], true);
			
			if (!$is_updated) {
				return;
			}
			
			$do_rebuild = false;
		}
		
		StoreTypeObjectsProcessing::cacheTypesObjectSubs($do_rebuild);
	}
	
	public static function buildTypesObjectsCache($arr_options = []) {
		
		$arr_job = cms_jobs::getJob('cms_nodegoat_definitions', 'cacheTypesObjects');
		
		$arr_job['reset'] = true;
				
		cms_jobs::runJob('cms_nodegoat_definitions', 'cacheTypesObjects', 'reset', $arr_job);
	}

	// Reversal
	
	public static function runReversals($arr_options = []) {
		
		$date = $arr_options['date_executed']['previous'];
		
		if ($arr_options['reset']) {
			
			$date = false;
		} else {
		
			$is_updated = FilterTypeObjects::getTypesUpdatedAfter($date, [], true);
			
			if (!$is_updated) {
				return;
			}
		}
		
		if ($arr_options['type_ids']) {
			$arr_reversals = StoreType::getTypes($arr_options['type_ids'], StoreType::TYPE_CLASS_REVERSAL);
		} else {
			$arr_reversals = StoreType::getTypes(false, StoreType::TYPE_CLASS_REVERSAL);
		}
		
		memoryBoost(false);
		
		$run_reversals = new StoreTypeObjectsReversals($arr_reversals, $date);
		$run_reversals->run();
	}
	
	public static function runReversalsSelection($arr_options = []) {
		
		$arr_job = cms_jobs::getJob('cms_nodegoat_definitions', 'runReversals');
		
		$arr_job['type_ids'] = $arr_options['type_ids'];
		$arr_job['reset'] = $arr_options['reset'];
				
		cms_jobs::runJob('cms_nodegoat_definitions', 'runReversals', false, $arr_job);
	}
	
	// Cleanup
	
	public static function cleanTypesObjects($arr_options = []) {
		
		StoreTypeObjectsProcessing::cleanTypesObjects();
	}
	
	public static function cleanOrphans($arr_options = []) {
		
		if ($arr_options['model']) {
			
			self::cleanOrphansModel();
		}
		
		if ($arr_options['data']) {
			
			self::cleanOrphansData();
		}
		
		if ($arr_options['media']) {
			
			self::cleanOrphansMedia();
		}
	}
		
	// Graph analysis
	
	public static function runGraphAnalysisService($arr_options) {
				
		if (!$arr_options['port']) {
			error(getLabel('msg_missing_information'));
		}

		$process = new ProcessProgram([DIR_PROGRAMS_RUN.'graph_analysis', '--port', (int)$arr_options['port']]);
		
		$cleanup_id = Mediator::attach('cleanup', false, function() use ($process) {

			$process->close(true);
		});
		
		$num_time_status = 0;

		while (true) {
			
			Mediator::checkState(); // Check state of this service
			
			$process->checkOutput(true, true); // Check state of the process
			
			$str_error = $process->getError();
			
			if ($str_error !== '') {
				
				error(__METHOD__.' ERROR:'.EOL_1100CC
					.strIndent($str_error),
				TROUBLE_NOTICE); // Make notice
			}
			
			$str_result = $process->getOutput();
			
			if ($str_result) {
				
				$str_separator = EOL_1100CC;
				$str_line = strtok($str_result, $str_separator);

				while ($str_line !== false) {
					
					$arr_result = json_decode($str_line, true);
					
					if ($arr_result) { // JSON output
						
						if (isset($arr_result['statistics'])) {
						
							$num_time = time();
							
							if (($num_time - $num_time_status) > static::$num_graph_analysis_timeout_status) {

								message('Status:'.EOL_1100CC
									.'	Jobs: total = '.num2String($arr_result['statistics']['jobs']).' timeouts = '.num2String($arr_result['statistics']['timeouts']),
								'GRAPH ANALYSIS'); // Provide status update and keep database connection alive

								$num_time_status = $num_time;
							}
						}
					} else {
					
						message($str_line, 'GRAPH ANALYSIS');
					}
					
					$str_line = strtok($str_separator);
				}
			}
			
			if (!$process->isRunning(false)) {
				
				$process->close();
				
				Mediator::remove('cleanup', $cleanup_id);
				
				break;
			}
		}
	}
	
	public static function checkGraphAnalysisService() {
		
		$arr_job = cms_jobs::getJob('cms_nodegoat_definitions', 'runGraphAnalysisService');
		
		if ($arr_job && $arr_job['process_id']) {
			
			$arr_job['host'] = 'http://127.0.0.1:'.$arr_job['port'].'/graph/';
			
			return $arr_job;
		} else {
			return false;
		}	
	}
	
	// Information retrieval
	
	public static function runInformationRetrievalService($arr_options) {
				
		if (!$arr_options['port']) {
			error(getLabel('msg_missing_information'));
		}
		
		$path_store = DIR_ROOT_STORAGE.DIR_HOME.DIR_CMS.DIR_PRIVATE.'information_retrieval/';
		FileStore::makeDirectoryTree($path_store);
		
		$process = new ProcessProgram([DIR_PROGRAMS_RUN.'information_retrieval', '--port', (int)$arr_options['port'], '--path', $path_store]);
		
		$cleanup_id = Mediator::attach('cleanup', false, function() use ($process) {

			$process->close(true);
		});
		
		$num_time_status = 0;

		while (true) {
			
			Mediator::checkState(); // Check state of this service
			
			$process->checkOutput(true, true); // Check state of the process
			
			$str_error = $process->getError();
			
			if ($str_error !== '') {
				
				error(__METHOD__.' ERROR:'.EOL_1100CC
					.strIndent($str_error),
				TROUBLE_NOTICE); // Make notice
			}
			
			$str_result = $process->getOutput();
			
			if ($str_result) {
				
				$str_separator = EOL_1100CC;
				$str_line = strtok($str_result, $str_separator);

				while ($str_line !== false) {
					
					$arr_result = json_decode($str_line, true);
					
					if ($arr_result) { // JSON output
						
						if (isset($arr_result['statistics'])) {
							
							$num_time = time();
							
							if (($num_time - $num_time_status) > static::$num_information_retrieval_timeout_status) {
								
								message('Status:'.EOL_1100CC
									.'	Jobs: Total = '.num2String($arr_result['statistics']['jobs']),
								'INFO RETRIEVAL'); // Provide status update and keep database connection alive
					
								$num_time_status = $num_time;
							}
						}
					} else {
					
						message($str_line, 'INFO RETRIEVAL');
					}
					
					$str_line = strtok($str_separator);
				}
			}
			
			if (!$process->isRunning(false)) {
				
				$process->close();
				
				Mediator::remove('cleanup', $cleanup_id);
				
				break;
			}
		}
	}
	
	public static function runInformationRetrievalIndexing($arr_options = []) {
		
		$date_start = false;
		$date_end = false;
		
		if (!$arr_options['reset']) {
			
			$is_updated = FilterTypeObjects::getTypesUpdatedAfter($arr_options['date_executed']['previous'], [], true);
			
			if (!$is_updated) {
				return;
			}
			
			$date_start = $arr_options['date_executed']['previous'];
			$date_end = $arr_options['date_executed']['now'];
		}
			
		$str_host = self::getInformationRetrievalHost();

		$ir = new IndexTypeObjectsInformationRetrieval($str_host);
		$ir->setMode(($arr_options['reset'] ? IndexTypeObjectsInformationRetrieval::MODE_OVERWRITE : IndexTypeObjectsInformationRetrieval::MODE_UPDATE));
		
		if ($date_end) {
			$ir->setObjectsByStatus($date_start, $date_end);
		}
		
		$ir->build();
	}
	
	public static function buildInformationRetrievalIndex($arr_options = []) {
		
		$arr_job = cms_jobs::getJob('cms_nodegoat_definitions', 'runInformationRetrievalIndexing');
		
		$arr_job['reset'] = true;
				
		cms_jobs::runJob('cms_nodegoat_definitions', 'runInformationRetrievalIndexing', false, $arr_job);
	}
		
	public static function getInformationRetrievalHost() {
		
		$str_host = Settings::get('information_retrieval_service', 'host');
		
		if ($str_host == 'service') {
			
			$arr_job = self::checkInformationRetrievalService();
			
			if (!$arr_job) {
				error(getLabel('msg_information_retrieval_no_service'));
			}
			
			$str_host = $arr_job['host'];
		}
		
		return $str_host;
	}
	
	public static function checkInformationRetrievalService() {
		
		$arr_job = cms_jobs::getJob('cms_nodegoat_definitions', 'runInformationRetrievalService');
		
		if ($arr_job && $arr_job['process_id']) {
			
			$arr_job['host'] = 'http://127.0.0.1:'.$arr_job['port'].'/';
			
			return $arr_job;
		} else {
			return false;
		}	
	}
	
	// Other
	
	public static function changeTableValueTypeVector() {
		
		// Prepare
		
		$str_sql = "
			ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." DROP COLUMN IF EXISTS embed_normalise_new;
			ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." DROP COLUMN IF EXISTS embed_normalise_new;
		";
		
		if (DB::ENGINE_IS_MYSQL) {
			
			$str_sql .= "
				ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." ADD COLUMN embed_normalise_new VECTOR(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.") AFTER embed_normalise;
				ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." ADD COLUMN embed_normalise_new VECTOR(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.") AFTER embed_normalise;
			";
		} else {
			
			$str_sql .= "
				ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." ADD COLUMN embed_normalise_new TYPE vector(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.");
				ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." ADD COLUMN embed_normalise_new TYPE vector(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.");
			";
		}
		
		DB::queryMulti($str_sql);
		
		$str_sql = '';
		$num_sql = 0;
		
		// Object Definitions
		
		status('Processing Object Definitions.');
		
		$num_total = 0;
		
		$func_sql = function() use (&$str_sql, &$num_sql, &$num_total) {

			/*
			$str_sql[0] = ' '; // Remove leading ,
			
			DB::query("INSERT INTO ".DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')."
				(object_id, object_description_id, identifier, version, embed_normalise_new)
					VALUES
				".$str_sql."
				".DBFunctions::onConflict('object_id, object_description_id, identifier, version', ['embed_normalise_new'])."
			");
			
			DB::query("
				WITH updated(object_id, object_description_id, identifier, version, embed_normalise_new) AS (
					VALUES
						".$str_sql."
				)
				UPDATE ".DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." target
					SET embed_normalise_new = updated.embed_normalise_new
				FROM updated
				WHERE (target.object_id = updated.object_id AND target.object_description_id = updated.object_description_id AND target.identifier = updated.identifier AND target.version = updated.version);
			");*/
			
			DB::queryMulti($str_sql);
			
			$num_total += $num_sql;
			
			$str_sql = '';
			$num_sql = 0;
		};
		
		while (true) {
			
			$str_table_name = DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS');

			$res = DB::query("
				SELECT
					object_id, object_description_id, identifier, version, embed
				FROM ".$str_table_name."
				WHERE embed_normalise_new IS NULL
				LIMIT 2000
			");
			
			if (!$res->getRowCount()) {
				break;
			}
			
			DB::startTransaction();

			while ($arr_row = $res->fetchRow()) {
				
				try {
					
					$str = FormatTypeObjects::formatToVector($arr_row[4]);
					$str = FormatTypeObjects::vector2VectorValid($str);
								
					//$str_sql .= ',('.$arr_row[0].', '.$arr_row[1].', '.$arr_row[2].', '.$arr_row[3].', '.FormatTypeObjects::formatToSQLEscape('vector', $str, true).')';
					$str_sql .= 'UPDATE '.$str_table_name.' SET embed_normalise_new = '.FormatTypeObjects::formatToSQLEscape('vector', $str, true).' WHERE object_id = '.$arr_row[0].' AND object_description_id = '.$arr_row[1].' AND identifier = '.$arr_row[2].' AND version = '.$arr_row[3].';';
					
					$num_sql++;
				} catch (Exception $e) {
					
					message($arr_row);
				}
				
				if ($num_sql === 500) {
					
					$func_sql();
					
					DB::commitTransaction();
					
					status('Processed <strong>'.$num_total.'</strong> Object Definitions.');
					
					DB::startTransaction();
				}
			}
			
			if ($num_sql != 0) {
				$func_sql();
			}
			
			DB::commitTransaction();
		}
		
		status('Processed <strong>'.$num_total.'</strong> Object Definitions.');
		
		// Sub-Object Definitions
		
		status('Processing Sub-Object Definitions.');
		
		$num_total = 0;
		
		$func_sql = function() use (&$str_sql, &$num_sql, &$num_total) {
			
			/*$str_sql[0] = ' '; // Remove leading ,
		
			DB::query("INSERT INTO ".DB::getTable('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')."
				(object_sub_id, object_sub_description_id, version, embed_normalise_new)
					VALUES
				".$str_sql."
				".DBFunctions::onConflict('object_sub_id, object_sub_description_id, version', ['embed_normalise_new'])."
			");*/
			
			DB::queryMulti($str_sql);
			
			$num_total += $num_sql;
			
			$str_sql = '';
			$num_sql = 0;
		};
		
		while (true) {
			
			$str_table_name = DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS');
			
			$res = DB::query("
				SELECT
					object_sub_id, object_sub_description_id, version, embed
				FROM ".$str_table_name."
				WHERE embed_normalise_new IS NULL
				LIMIT 2000
			");
			
			if (!$res->getRowCount()) {
				break;
			}
			
			DB::startTransaction();
			
			while ($arr_row = $res->fetchRow()) {
				
				$str = FormatTypeObjects::formatToVector($arr_row[3]);
				$str = FormatTypeObjects::vector2VectorValid($str);
							
				//$str_sql .= ',('.$arr_row[0].', '.$arr_row[1].', '.$arr_row[2].', '.FormatTypeObjects::formatToSQLEscape('vector', $str, true).')';
				$str_sql .= 'UPDATE '.$str_table_name.' SET embed_normalise_new = '.FormatTypeObjects::formatToSQLEscape('vector', $str, true).' WHERE object_sub_id = '.$arr_row[0].' AND object_sub_description_id = '.$arr_row[1].' AND version = '.$arr_row[2].';';
				
				$num_sql++;
				
				if ($num_sql === 500) {
					
					$func_sql();
					
					DB::commitTransaction();
					
					status('Processed <strong>'.$num_total.'</strong> Sub-Object Definitions.');
					
					DB::startTransaction();
				}
			}
			
			if ($num_sql != 0) {
				$func_sql();
			}
			
			DB::commitTransaction();
		}
		
		status('Processed <strong>'.$num_total.'</strong> Sub-Object Definitions.');
		
		// Rename
		
		status('Renaming table columns.');
		
		$str_sql = "
			ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." DROP COLUMN embed_normalise;
			ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." RENAME COLUMN embed_normalise_new TO embed_normalise;
			ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." DROP COLUMN embed_normalise;
			ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." RENAME COLUMN embed_normalise_new TO embed_normalise;
		";
		
		if (DB::ENGINE_IS_MYSQL) {
			
			$str_sql .= "
				ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." MODIFY COLUMN embed_normalise VECTOR(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.") NOT NULL;
				ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." MODIFY COLUMN embed_normalise VECTOR(".FormatTypeObjects::VALUE_VECTOR_DIMENSIONS.") NOT NULL;
			";
		} else {
			
			$str_sql .= "
				ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_DEFINITIONS_VECTORS')." ALTER COLUMN embed_normalise SET NOT NULL;
				ALTER TABLE ".DB::getTableName('DATA_NODEGOAT_TYPE_OBJECT_SUB_DEFINITIONS_VECTORS')." ALTER COLUMN embed_normalise SET NOT NULL;
			";
		}
		
		DB::queryMulti($str_sql);
	}
}

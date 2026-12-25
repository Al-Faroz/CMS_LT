-- CMS LT Page Editor Object placement V1
-- Run after database/sql/007_object_library_schema.sql.
-- Backup database cms_lt before execution. No content is inserted.
ALTER TABLE page_blocks DROP CONSTRAINT chk_page_blocks_type;
ALTER TABLE page_blocks ADD CONSTRAINT chk_page_blocks_type
 CHECK (block_type IN ('richText','objectReference'));
SELECT COUNT(*) AS object_reference_blocks FROM page_blocks WHERE block_type='objectReference';
SELECT COUNT(*) AS object_placements FROM page_block_object_refs;

-- CMS LT Page Editor Object Placement V1
-- Run after database/sql/007_object_library_schema.sql.
-- Select database cms_lt and take a backup before execution.
-- This updates the Page Block type constraint; it does not insert content or Object instances.

ALTER TABLE page_blocks DROP CONSTRAINT chk_page_blocks_type;

ALTER TABLE page_blocks
    ADD CONSTRAINT chk_page_blocks_type
    CHECK (block_type IN ('richText', 'objectReference'));

-- Verification: both counts may correctly remain zero until an editor saves a placement.
SELECT COUNT(*) AS object_reference_blocks
FROM page_blocks
WHERE block_type = 'objectReference';

SELECT COUNT(*) AS object_placements
FROM page_block_object_refs;

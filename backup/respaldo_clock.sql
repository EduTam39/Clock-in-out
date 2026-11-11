
SET NOCOUNT ON;
DECLARE @archivo NVARCHAR(400) =
    N'Clock_in_out_auto_' + FORMAT(GETDATE(), 'yyyyMMdd_HHmm') + N'.bak';

PRINT 'Respaldando en: ' + @archivo;
BACKUP DATABASE [Clock_in_out] TO DISK = @archivo WITH INIT, CHECKSUM;
RESTORE VERIFYONLY FROM DISK = @archivo WITH CHECKSUM;
PRINT 'Respaldo verificado correctamente.';
